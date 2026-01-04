/** @type {import('tailwindcss').Config} */
module.exports = {
  content: require("fast-glob").sync(["./**/*.php"]),
  safelist: [
    "mb-1",
    "mb-8",
    "w-4/12",
    "outline-0",
    "bg-gray-900",
    "btn-submit",
    "py-3",
    "h-56",
    "max-h-56",
    "outline-0",
    "bg-purple-600",
    "gap-2",
  ],
  theme: {
    container: {
      center: true,
      padding: "1rem",
    },
    extend: {},
  },
  plugins: [],
};
