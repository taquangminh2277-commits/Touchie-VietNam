/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './touchie-theme/**/*.php',
    './touchie-theme/assets/js/**/*.js',
    './index.html',
    './dist/**/*.html'
  ],
  theme: {
    extend: {
      colors: {
        boutique: {
          bg: '#FAF7F2',
          card: '#FFFFFF',
          dark: '#1C1917',
          espresso: '#3D2B1F',
          mocha: '#6B5344',
          sand: '#F2ECE4',
          gold: '#C5A880',
          terracotta: '#C85A17',
          terracotta_hover: '#AF4B0E',
          amber: '#D9822B',
          sage: '#7A8B7B',
          lavender: '#8E7C93'
        }
      },
      fontFamily: {
        serif: ['"Montserrat"', 'sans-serif'],
        display: ['"Montserrat"', 'sans-serif'],
        title: ['"Montserrat"', 'sans-serif'],
        sans: ['"Plus Jakarta Sans"', '-apple-system', 'BlinkMacSystemFont', 'sans-serif']
      },
      boxShadow: {
        'boutique-card': '0 10px 30px -5px rgba(61, 43, 31, 0.05), 0 2px 6px -1px rgba(61, 43, 31, 0.02)',
        'boutique-hover': '0 20px 35px -8px rgba(61, 43, 31, 0.12), 0 4px 10px -2px rgba(61, 43, 31, 0.05)',
        'boutique-drawer': '-10px 0 35px rgba(28, 25, 23, 0.15)'
      }
    }
  },
  plugins: []
};
