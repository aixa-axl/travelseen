/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './*.php',
    './templates/**/*.php',
    './assets/js/**/*.js',
  ],
  safelist: [
    'ts-newsletter-card--teal',
    'ts-newsletter-card--secondary',
    'ts-newsletter-card--primary',
  ],
  theme: {
    extend: {
      colors: {
        primary: '#0c1535',
        secondary: '#f1fafd',
        muted: '#6c738b',
        gold: '#b09a72',
      },
      fontFamily: {
        display: ['"IvyOra Display"', 'Georgia', 'serif'],
        sans: ['Inter', 'system-ui', 'sans-serif'],
      },
      maxWidth: {
        site: '1280px',
      },
    },
  },
  plugins: [],
};
