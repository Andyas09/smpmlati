const THEME_KEY = "theme"
localStorage.removeItem(THEME_KEY)
document.documentElement.setAttribute('data-bs-theme', 'light')
