<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Template;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(
            Template::withExists(['favoritedBy as is_favorite' => fn ($q) => $q->where('companies.id', $request->company()->id)])
                ->orderByDesc('is_favorite')
                ->latest()
                ->get()
        );
    }

    // Favorito é por empresa: templates são globais, então nunca altere o registro do template.
    public function toggleFavorite(Request $request, Template $template)
    {
        $result = $template->favoritedBy()->toggle([$request->company()->id]);

        return response()->json(['is_favorite' => !empty($result['attached'])]);
    }
}
