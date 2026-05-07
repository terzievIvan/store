/** @type {import('tailwindcss').Config} */
module.exports = {
  // Вказуємо шляхи до всіх PHP файлів, де є класи Tailwind
  content: [
    "./*.php",
    "./templates/**/*.php"
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}