import preset from '../../../../vendor/filament/filament/tailwind.config.preset'

export default {
    presets: [preset],
    content: [
        './app/Filament/**/*.php',
        './resources/views/filament/**/*.blade.php',
        './vendor/filament/**/*.blade.php',
    ],
    darkMode: 'class',
    theme: {
        extend: {
            colors: {
                "on-primary-container": "#eeefff",
                "surface-container-highest": "#2d3449",
                "secondary": "#89ceff",
                "surface-bright": "#31394d",
                "on-primary-fixed-variant": "#003ea8",
                "on-secondary-fixed": "#001e2f",
                "on-error-container": "#ffdad6",
                "outline": "#8d90a0",
                "inverse-surface": "#dae2fd",
                "primary-fixed-dim": "#b4c5ff",
                "surface-container": "#171f33",
                "on-surface": "#dae2fd",
                "inverse-primary": "#0053db",
                "on-secondary-container": "#00344e",
                "surface": "#0b1326",
                "surface-container-lowest": "#060e20",
                "on-tertiary-fixed": "#360f00",
                "on-error": "#690005",
                "on-tertiary-fixed-variant": "#7d2d00",
                "secondary-fixed": "#c9e6ff",
                "on-primary-fixed": "#00174b",
                "primary-fixed": "#dbe1ff",
                "error": "#ffb4ab",
                "tertiary": "#ffb596",
                "surface-tint": "#b4c5ff",
                "surface-variant": "#2d3449",
                "surface-container-low": "#131b2e",
                "tertiary-fixed": "#ffdbcd",
                "tertiary-fixed-dim": "#ffb596",
                "on-tertiary-container": "#ffede6",
                "secondary-container": "#00a2e6",
                "background": "#0b1326",
                "secondary-fixed-dim": "#89ceff",
                "on-tertiary": "#581e00",
                "on-primary": "#002a78",
                "error-container": "#93000a",
                "primary": "#b4c5ff",
                "inverse-on-surface": "#283044",
                "on-surface-variant": "#c3c6d7",
                "on-secondary": "#00344d",
                "tertiary-container": "#bc4800",
                "on-background": "#dae2fd",
                "on-secondary-fixed-variant": "#004c6e",
                "primary-container": "#2563eb",
                "outline-variant": "#434655",
                "surface-dim": "#0b1326",
                "surface-container-high": "#222a3d"
            },
            fontFamily: {
                sans: ['Inter', 'sans-serif'],
                display: ['Geist', 'sans-serif'],
                mono: ['JetBrains Mono', 'monospace'],
            }
        }
    }
}
