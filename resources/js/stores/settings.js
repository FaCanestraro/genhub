import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '@/services/api'

// WCAG contrast helpers for the company color (any hex the company picks).
const DARK_BG = [14, 14, 14] // --cor-fundo
const luminance = (rgb) => {
    const [r, g, b] = rgb.map(v => { v /= 255; return v <= 0.03928 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4 })
    return 0.2126 * r + 0.7152 * g + 0.0722 * b
}
const contrast = (a, b) => { const [x, y] = [luminance(a), luminance(b)].sort((m, n) => n - m); return (x + 0.05) / (y + 0.05) }
const toHex = (rgb) => '#' + rgb.map(v => Math.round(v).toString(16).padStart(2, '0')).join('')

export function brandContrast(hex) {
    const m = /^#?([0-9a-f]{6})$/i.exec(String(hex).trim())
    if (!m) return {}
    const rgb = [0, 2, 4].map(i => parseInt(m[1].slice(i, i + 2), 16))
    const text = contrast(rgb, [255, 255, 255]) >= contrast(rgb, [11, 11, 11]) ? '#ffffff' : '#0b0b0b'
    // Lighten toward white until it reads on the dark background (4.5:1).
    let accent = rgb
    for (let t = 0; contrast(accent, DARK_BG) < 4.5 && t < 1; t += 0.05) accent = rgb.map(v => v + (255 - v) * t)
    return { text, accent: toHex(accent) }
}

export const useSettingsStore = defineStore('settings', () => {
    const primaryColor = ref('#7c3aed')
    const logoUrl      = ref(null)
    const nomeEmpresa  = ref('')
    const loaded       = ref(false)

    function applyColor(color) {
        if (!color) return
        primaryColor.value = color
        const root = document.documentElement.style
        root.setProperty('--brand', color)
        // Derive a slightly darker shade for hover
        root.setProperty('--brand-hover', `color-mix(in srgb, ${color} 82%, black)`)
        // Legible text on the brand (button) and a brand accent readable on the dark background.
        const { text, accent } = brandContrast(color)
        if (text) root.setProperty('--brand-text', text)
        if (accent) root.setProperty('--brand-accent', accent)
    }

    async function load() {
        if (loaded.value) return
        try {
            const { data } = await api.get('/settings')
            if (data.cor_primaria) applyColor(data.cor_primaria)
            if (data.logo_url)    logoUrl.value = data.logo_url
            if (data.nome_empresa) nomeEmpresa.value = data.nome_empresa
        } catch {
            // Use defaults silently
        } finally {
            loaded.value = true
        }
    }

    async function save(payload) {
        const { data } = await api.put('/settings', payload)
        if (data.cor_primaria) applyColor(data.cor_primaria)
        if ('logo_url' in data)    logoUrl.value = data.logo_url
        if ('nome_empresa' in data) nomeEmpresa.value = data.nome_empresa
        return data
    }

    async function uploadLogo(file) {
        const form = new FormData()
        form.append('logo', file)
        const { data } = await api.post('/settings/logo', form, {
            headers: { 'Content-Type': 'multipart/form-data' },
        })
        logoUrl.value = data.logo_url
        return data.logo_url
    }

    // Back to the CREATIQ defaults (on logout): drop the company's color from <html> so the
    // CSS :root values apply again, and force a fresh load for whoever logs in next.
    function reset() {
        document.documentElement.style.removeProperty('--brand')
        document.documentElement.style.removeProperty('--brand-hover')
        document.documentElement.style.removeProperty('--brand-text')
        document.documentElement.style.removeProperty('--brand-accent')
        primaryColor.value = '#7c3aed'
        logoUrl.value = null
        nomeEmpresa.value = ''
        loaded.value = false
    }

    return { primaryColor, logoUrl, nomeEmpresa, loaded, applyColor, load, save, uploadLogo, reset }
})
