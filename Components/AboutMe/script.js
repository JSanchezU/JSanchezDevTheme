document.addEventListener('DOMContentLoaded', () => {
  const elements = document.querySelectorAll('[data-scroll]')

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible')
        observer.unobserve(entry.target)
      }
    })
  }, { threshold: 0.3 })

  elements.forEach(el => observer.observe(el))
})

