/** @type {import('tailwindcss').Config} */
module.exports = {
  darkMode: 'class',
  content: [
    './**/*.html',
    './**/*.php',
    './node_modules/preline/dist/*.js',
    './assets/js/toasts.js',
    '.assets/js/darkmode.js'
  ],
  theme: {
    extend: {},
  },
  plugins: [
    require('preline/plugin'),
    require('@tailwindcss/forms')],
};
