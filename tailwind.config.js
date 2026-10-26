import defaultTheme from 'tailwindcss/defaultTheme';
import colors from 'tailwindcss/colors';
import plugin from 'tailwindcss/plugin';
import forms from '@tailwindcss/forms';

/*
|--------------------------------------------------------------------------
| Temas: claro (padrão), escuro e alto contraste
|--------------------------------------------------------------------------
| As paletas usadas nas views (gray, slate, emerald, red, amber, blue,
| purple, pink, ifg e sidebar) viram variáveis CSS (--c-<família>-<tom>).
| O tema ativo vem do atributo data-theme no <html> ("dark" ou "contrast";
| sem atributo = claro). Assim todas as classes existentes (bg-gray-50,
| text-emerald-800, border-red-200...) mudam de cor sem editar as views.
*/

const ifg = {
    50: '#f0faf4',
    100: '#d9f2e3',
    200: '#b3e6c9',
    300: '#7dd3a9',
    400: '#47ba84',
    500: '#27a066',
    600: '#1a7f50',
    700: '#176643',
    800: '#155237',
    950: '#092318',
};

const sidebar = {
    light: { DEFAULT: '#0f2e1e', hover: '#1a4530', active: '#1e5238', text: '#a3c9b4' },
    dark: { DEFAULT: '#08150f', hover: '#12281d', active: '#1a4630', text: '#a3c9b4' },
    contrast: { DEFAULT: '#000000', hover: '#262626', active: '#005a2f', text: '#ffffff' },
};

const families = {
    gray: colors.gray,
    slate: colors.slate,
    emerald: colors.emerald,
    red: colors.red,
    amber: colors.amber,
    blue: colors.blue,
    purple: colors.purple,
    pink: colors.pink,
    ifg,
};

const accentFamilies = ['emerald', 'red', 'amber', 'blue', 'purple', 'pink'];

// Neutros: escala esverdeada no escuro; preto/branco puros no alto contraste.
const neutral = {
    dark: {
        50: '#17231e', 100: '#1c2a24', 200: '#2a3a33', 300: '#3a4d44', 400: '#8fa398', 500: '#9db0a6',
        600: '#adbcb4', 700: '#c5d1ca', 800: '#dbe4de', 900: '#eef3f0', 950: '#f7faf8',
    },
    contrast: {
        50: '#0d0d0d', 100: '#1a1a1a', 200: '#a3a3a3', 300: '#d4d4d4', 400: '#d4d4d4', 500: '#e5e5e5',
        600: '#f0f0f0', 700: '#ffffff', 800: '#ffffff', 900: '#ffffff', 950: '#ffffff',
    },
};

const ifgThemes = {
    dark: {
        50: '#0e2a1d', 100: '#133a27', 200: '#1a4a33', 300: '#7dd3a9', 400: '#47ba84',
        500: '#27a066', 600: '#1a7f50', 700: '#176643', 800: '#155237', 950: '#092318',
    },
    contrast: {
        50: '#000000', 100: '#000000', 200: '#7dd3a9', 300: '#7dd3a9', 400: '#47ba84',
        500: '#0a7a43', 600: '#00592d', 700: '#004023', 800: '#b3e6c9', 950: '#000000',
    },
};

// Cores de status: os tons claros (50-300) viram fundos escuros e os escuros (800-950) viram texto claro;
// 400-700 ficam iguais para preservar botões sólidos (bg-red-600 text-white).
function accent(o, theme) {
    if (theme === 'dark') {
        return { 50: o[950], 100: o[900], 200: o[800], 300: o[700], 400: o[400], 500: o[500], 600: o[600], 700: o[700], 800: o[200], 900: o[100], 950: o[50] };
    }
    return { 50: '#000000', 100: '#000000', 200: o[300], 300: o[300], 400: o[400], 500: o[500], 600: o[600], 700: o[700], 800: o[200], 900: o[100], 950: o[50] };
}

function scale(name, original, theme) {
    if (theme === 'light') return original;
    if (name === 'gray' || name === 'slate') return neutral[theme];
    if (name === 'ifg') return ifgThemes[theme];
    return accent(original, theme);
}

const rgb = (hex) => [1, 3, 5].map((i) => parseInt(hex.slice(i, i + 2), 16)).join(' ');
const channel = (name, key) => `rgb(var(--c-${name}-${key}) / <alpha-value>)`;

const themeVariables = (theme) => {
    const vars = {};
    for (const [name, original] of Object.entries(families)) {
        for (const [key, hex] of Object.entries(scale(name, original, theme))) {
            vars[`--c-${name}-${key}`] = rgb(hex);
        }
    }
    for (const [key, hex] of Object.entries(sidebar[theme])) {
        vars[key === 'DEFAULT' ? '--c-sidebar' : `--c-sidebar-${key}`] = rgb(hex);
    }
    return vars;
};

const familyColors = Object.fromEntries(
    Object.entries(families).map(([name, original]) => [
        name,
        Object.fromEntries(Object.keys(original).map((key) => [key, channel(name, key)])),
    ]),
);

const themePlugin = plugin(({ addBase }) => {
    const darkContrast = ['dark', 'contrast'];
    const base = {
        ':root': themeVariables('light'),
        'html[data-theme="dark"]': themeVariables('dark'),
        'html[data-theme="contrast"]': themeVariables('contrast'),
    };

    // Os tons 600 e 700 das cores de status são usados também como fundo sólido/hover
    // (bg-red-600, hover:bg-red-700), por isso o texto nesses tons é clareado à parte.
    for (const theme of darkContrast) {
        for (const family of accentFamilies) {
            // 700 aparece em selos sobre fundo tingido (bg-red-100 text-red-700): precisa do tom mais claro
            base[`html[data-theme="${theme}"] .text-${family}-700`] = {
                color: `rgb(${rgb(families[family][300])}) !important`,
            };
            base[`html[data-theme="${theme}"] :is(.text-${family}-600, [class~="!text-${family}-600"])`] = {
                color: `rgb(${rgb(families[family][theme === 'dark' ? 400 : 300])}) !important`,
            };
        }
        // Textos claros sobre heróis escuros (text-ifg-100/200) não podem acompanhar a inversão dos fundos
        for (const tom of [100, 200]) {
            base[`html[data-theme="${theme}"] .text-ifg-${tom}`] = { color: `rgb(${rgb(ifg[tom])}) !important` };
        }
        // Texto de marca (links e destaques em verde) legível sobre fundo escuro
        base[`html[data-theme="${theme}"] :is(.text-ifg-600, .text-ifg-700, .text-ifg-800, .hover\\:text-ifg-700:hover, .hover\\:text-ifg-800:hover, .group:hover .group-hover\\:text-ifg-600)`] = {
            color: theme === 'dark' ? '#7dd3a9 !important' : '#ffd600 !important',
        };
    }

    addBase(base);
});

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                mono: ['DM Mono', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                ...familyColors,
                sidebar: {
                    DEFAULT: 'rgb(var(--c-sidebar) / <alpha-value>)',
                    hover: channel('sidebar', 'hover'),
                    active: channel('sidebar', 'active'),
                    text: channel('sidebar', 'text'),
                },
            },
            spacing: {
                4.5: '1.125rem',
                18: '4.5rem',
            },
        },
    },

    plugins: [forms, themePlugin],
};
