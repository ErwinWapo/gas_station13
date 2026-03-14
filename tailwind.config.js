import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import daisyui from 'daisyui';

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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Custom colors for your gasoline system
                'rfv-primary': '#1e293b',
                'rfv-secondary': '#0f172a',
                'rfv-accent': '#3b82f6',
                'rfv-success': '#10b981',
                'rfv-warning': '#f59e0b',
                'rfv-danger': '#ef4444',
                'rfv-gray': '#f9fafb',
            },
            backgroundImage: {
                'sidebar-gradient': 'linear-gradient(180deg, #1e293b 0%, #0f172a 100%)',
                'card-gradient': 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
            },
            boxShadow: {
                'sidebar': '0 0 20px rgba(0, 0, 0, 0.3)',
                'card': '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
                'card-lg': '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)',
            },
            borderRadius: {
                'sidebar': '0 12px 12px 0',
                'card': '12px',
            },
        },
    },

    plugins: [
        forms,
        daisyui,
    ],
    
    daisyui: {
        themes: [
            {
                rfv: {
                    "primary": "#1e293b",      // Dark blue from your sidebar
                    "primary-content": "#ffffff",
                    
                    "secondary": "#0f172a",    // Darker blue from sidebar gradient
                    "secondary-content": "#ffffff",
                    
                    "accent": "#3b82f6",       // Blue accent (matches active state)
                    "accent-content": "#ffffff",
                    
                    "neutral": "#f9fafb",      // Light gray background
                    "neutral-content": "#1f2937",
                    
                    "base-100": "#ffffff",     // White content background
                    "base-200": "#f9fafb",     // Light gray
                    "base-300": "#e5e7eb",     // Border gray
                    
                    "info": "#0ea5e9",
                    "success": "#10b981",
                    "warning": "#f59e0b",
                    "error": "#ef4444",
                    
                    // Custom variables for your design
                    "--rounded-box": "12px",
                    "--rounded-btn": "8px",
                    "--rounded-badge": "9999px",
                    "--animation-btn": "0.25s",
                    "--animation-input": "0.2s",
                    "--btn-text-case": "normal-case",
                    "--btn-focus-scale": "0.95",
                    "--border-btn": "1px",
                    "--tab-border": "1px",
                    "--tab-radius": "8px",
                }
            }
        ],
        darkTheme: false,
        base: true,
        styled: true,
        utils: true,
        prefix: "",
        logs: true,
        themeRoot: ":root",
    },
};