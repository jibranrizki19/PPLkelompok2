/** Token desain mengikuti Dokumen Rancangan UI/UX (Bab IV dan Subbab 7.1). */
export default {
  content: ['./index.html', './src/**/*.{js,jsx}'],
  theme: {
    extend: {
      colors: {
        primary: { DEFAULT: '#0F766E', light: '#CCFBF1', dark: '#115E59' },
        danger: '#B91C1C',
        info: '#2563EB',
        barter: '#4F46E5',
        warning: '#D97706',
        success: '#16A34A',
      },
      fontFamily: { sans: ['Inter', 'system-ui', 'Segoe UI', 'sans-serif'] },
      borderRadius: { card: '0.5rem' },
    },
  },
  plugins: [],
};
