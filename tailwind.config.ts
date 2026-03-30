import type { Config } from 'tailwindcss'

export default <Partial<Config>>{
    darkMode: 'class',
    theme: {
        extend: {
            colors: {
                primary: '#1152d4',
                accent: '#f59e0b',
                'background-light': '#f5f5f0',
                'background-dark': '#0a0a0a',
                'surface-light': '#ffffff',
                'surface-dark': '#141414',
                'border-brutal': '#1a1a1a',
            },
            fontFamily: {
                heading: ['"Bricolage Grotesque"', 'serif'],
                body: ['Outfit', 'sans-serif'],
                mono: ['"JetBrains Mono"', 'monospace'],
            },
            borderWidth: {
                '3': '3px',
            },
            boxShadow: {
                'brutal': '4px 4px 0px 0px #1a1a1a',
                'brutal-sm': '2px 2px 0px 0px #1a1a1a',
                'brutal-lg': '6px 6px 0px 0px #1a1a1a',
                'brutal-primary': '4px 4px 0px 0px #1152d4',
                'brutal-hover': '6px 6px 0px 0px #1a1a1a',
                'brutal-active': '1px 1px 0px 0px #1a1a1a',
            },
            borderRadius: {
                DEFAULT: '0px',
                'sm': '2px',
                'md': '4px',
                'lg': '6px',
                'xl': '8px',
                '2xl': '10px',
                'full': '9999px',
            },
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/container-queries')
    ]
}
