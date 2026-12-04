/** @type {import('tailwindcss').Config} */
module.exports = {
  darkMode: 'class',
  content: [
    "./**/*.php",
    "./assets/js/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        pixora: {
          pink:    '#FF9BD2',
          purple:  '#C084FC',
          skyblue: '#7DD3FC',
          'light-bg':              '#FFF8FC',
          'light-card':            '#FFFFFF',
          'light-text-primary':    '#1E293B',
          'light-text-secondary':  '#64748B',
          'dark-bg':               '#0F172A',
          'dark-card':             '#1E293B',
          'dark-text-primary':     '#F8FAFC',
          'dark-text-secondary':   '#CBD5E1',
        }
      },
      fontFamily: {
        poppins: ['Poppins', 'sans-serif'],
        outfit:  ['Outfit', 'sans-serif'],
        nunito:  ['Nunito', 'sans-serif'],
        fredoka: ['Fredoka', 'sans-serif'],
      },
      borderRadius: {
        '4xl': '2rem',
        '5xl': '2.5rem',
        '6xl': '3rem',
      },
      animation: {
        'blob':      'blob 8s infinite ease-in-out',
        'float':     'float 5s ease-in-out infinite',
        'fadeInUp':  'fadeInUp 0.7s ease forwards',
        'pulseGlow': 'pulseGlow 2s infinite',
      },
      keyframes: {
        blob: {
          '0%, 100%': { transform: 'translate(0, 0) scale(1)' },
          '33%':       { transform: 'translate(28px, -42px) scale(1.08)' },
          '66%':       { transform: 'translate(-18px, 18px) scale(0.93)' },
        },
        float: {
          '0%, 100%': { transform: 'translateY(0) rotate(3deg)' },
          '50%':      { transform: 'translateY(-14px) rotate(3deg)' },
        },
        fadeInUp: {
          from: { opacity: '0', transform: 'translateY(24px)' },
          to:   { opacity: '1', transform: 'translateY(0)' },
        },
        pulseGlow: {
          '0%, 100%': { boxShadow: '0 0 0 0 rgba(192, 132, 252, 0.4)' },
          '50%':      { boxShadow: '0 0 0 12px rgba(192, 132, 252, 0)' },
        },
      },
    },
  },
  plugins: [],
}
