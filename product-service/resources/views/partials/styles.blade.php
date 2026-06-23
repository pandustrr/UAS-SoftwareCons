<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          sans: ['"Segoe UI"', 'Tahoma', 'Geneva', 'Verdana', 'sans-serif'],
        },
        colors: {
          earth: {
            50: '#fdfcfa',
            100: '#faf7f2',
            200: '#f3ebd8',
            300: '#e5d3b3',
            400: '#d0b284',
            500: '#b48a52',
            600: '#9b713e',
            700: '#b45309', // Primary Terracotta / Amber
            800: '#92400e', // Hover Amber
            900: '#451a03', // Deep Earthy Brown Text
            muted: '#78716c', // Stone grey
            border: '#e7e5e4', // Stone border
            bg: '#fcfbfa', // Warm Cream Alabaster
          }
        }
      }
    }
  }
</script>
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #fcfbfa;
    color: #451a03;
  }
  .view-section {
    display: none;
  }
  .view-section.active {
    display: block;
  }
  #view-auth.active {
    display: flex;
  }
  
  /* Active states for navigation and tabs */
  #main-nav button.active {
    background-color: #b45309 !important; /* earth-700 */
    color: #ffffff !important;
  }
  #main-nav button.active:hover {
    background-color: #92400e !important; /* earth-800 */
  }

  .auth-tabs button.active {
    color: #b45309 !important; /* earth-700 */
    border-bottom: 2px solid #b45309 !important;
  }
</style>
