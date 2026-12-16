<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $company = Company::create();
        $company->users()->attach($user->id, ['is_owner' => true]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            if ($user) {
                AuditLogger::log('auth', 'auth.login_failed', "Tentativa de login com senha incorreta para \"{$user->email}\"", [
                    'causer_id' => $user->id,
                    'status' => 'failed',
                ]);
            }

            throw ValidationException::withMessages([
                'email' => ['Credenciais inválidas.'],
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        AuditLogger::log('auth', 'auth.login', "Login realizado por \"{$user->email}\"", [
            'causer_id' => $user->id,
        ]);

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    /**
     * Companies the authenticated user belongs to, with their role/permissions in each — powers
     * the post-login company chooser and the always-visible switcher.
     */
    public function companies(Request $request)
    {
        $memberships = $request->user()->companyMemberships()->where('is_pending', false)->with(['company', 'role'])->get();

        return response()->json($memberships->map(fn ($m) => [
            'id' => $m->company->id,
            'name' => $m->company->name,
            'cnpj' => $m->company->cnpj,
            'is_owner' => $m->is_owner,
            'role' => $m->role ? [
                'id' => $m->role->id,
                'name' => $m->role->name,
                'permissions' => $m->role->permissions,
            ] : null,
        ])->values());
    }

    /**
     * Convites pendentes: alguém adicionou esta conta (já existente) a uma empresa. Só vira
     * acesso quando a própria pessoa aceita.
     */
    public function invitations(Request $request)
    {
        $pending = $request->user()->companyMemberships()->where('is_pending', true)->with(['company', 'role'])->latest()->get();

        return response()->json($pending->map(fn ($m) => [
            'company_id' => $m->company->id,
            'company_name' => $m->company->name,
            'role' => $m->role?->name,
            'invited_at' => $m->created_at,
        ])->values());
    }

    public function acceptInvitation(Request $request, int $companyId)
    {
        $membership = $this->pendingInvitation($request, $companyId);
        $membership->update(['is_pending' => false]);

        // Conta só-admin passa a ter acesso à área de cliente ao entrar numa empresa.
        if (!$request->user()->is_client) {
            $request->user()->forceFill(['is_client' => true])->save();
        }

        AuditLogger::log('settings', 'team_member.invitation_accepted', "\"{$request->user()->name}\" aceitou o convite para a equipe", [
            'company_id' => $companyId,
            'subject' => $request->user(),
        ]);

        return response()->json(['company_id' => $companyId]);
    }

    public function declineInvitation(Request $request, int $companyId)
    {
        $this->pendingInvitation($request, $companyId)->delete();

        AuditLogger::log('settings', 'team_member.invitation_declined', 'Convite para a equipe recusado', [
            'company_id' => $companyId,
        ]);

        return response()->json(null, 204);
    }

    private function pendingInvitation(Request $request, int $companyId): CompanyUser
    {
        return CompanyUser::where('company_id', $companyId)
            ->where('user_id', $request->user()->id)
            ->where('is_pending', true)
            ->firstOrFail();
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $request->user()->update($data);

        return response()->json($request->user()->fresh());
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, $request->user()->password)) {
            return response()->json(['message' => 'Senha atual incorreta.'], 422);
        }

        $request->user()->update(['password' => Hash::make($request->password)]);

        return response()->json(['message' => 'Senha alterada com sucesso.']);
    }

    public function logout(Request $request)
    {
        AuditLogger::log('auth', 'auth.logout', "Logout realizado por \"{$request->user()->email}\"", [
            'causer_id' => $request->user()->id,
        ]);

        $token = $request->user()->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return response()->json(['message' => 'Logout realizado com sucesso.']);
    }
}
