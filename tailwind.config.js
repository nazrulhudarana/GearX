/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        // Trevyqa Premium Gold
        primary: {
          50: '#FDFBF4',
          100: '#FBF5E4',
          200: '#F4E7C4',
          300: '#ECD59C',
          400: '#E1BE6B',
          500: '#D4AF37', // Main Gold
          600: '#B99426',
          700: '#95711B',
          800: '#7B5D1B',
          900: '#644D1B',
          950: '#38290B',
        },
        // Trevyqa Premium Dark
        secondary: {
          50: '#F6F6F6',
          100: '#E7E7E7',
          200: '#D1D1D1',
          300: '#B0B0B0',
          400: '#888888',
          500: '#6D6D6D',
          600: '#5D5D5D',
          700: '#4F4F4F',
          800: '#454545',
          900: '#3D3D3D',
          950: '#0A0A0A', // Main Black
        }
      },
      fontFamily: {
        sans: ['Hind Siliguri', 'sans-serif'],
      },
    },
  },
  plugins: [],
}