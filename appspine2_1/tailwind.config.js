/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./*.php",
    "./components/**/*.php",
    "./assets/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        // Your Brand Identity
        primary: {
          DEFAULT: '#0a5ed7',
          glow: 'rgba(10, 94, 215, 0.3)',
          dark: '#0848a5',
        },
        bg: {
          main: '#f8fafd',
          card: '#ffffff',
          secondary: '#f1f5f9',
        },
        text: {
          main: '#1a1d26',
          muted: '#64748b',
        }
      },
      fontFamily: {
        // Matches your Google Fonts imports
        sans: ['Inter', 'sans-serif'],
        heading: ['Space Grotesk', 'sans-serif'],
      },
      animation: {
        'marquee': 'marquee 30s linear infinite',
        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
        'float': 'float 6s ease-in-out infinite',
      },
      keyframes: {
        marquee: {
          '0%': { transform: 'translateX(0)' },
          '100%': { transform: 'translateX(-50%)' },
        },
        float: {
          '0%, 100%': { transform: 'translateY(0)' },
          '50%': { transform: 'translateY(-20px)' },
        }
      },
      boxShadow: {
        'soft': '0 20px 40px rgba(0, 0, 0, 0.06)',
        'glow': '0 10px 20px -10px rgba(10, 94, 215, 0.3)',
      }
    },
  },
  plugins: [],
}