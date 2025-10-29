// postcss.config.cjs

module.exports = {
  plugins: [
    require('@tailwindcss/postcss'), // <-- Ganti ke package yang baru
    require('autoprefixer'),
  ],
}