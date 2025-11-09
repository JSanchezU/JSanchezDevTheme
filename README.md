# SanchezDevTheme – Modern WordPress Starter Theme

A modular and high-performance WordPress theme built by **Javier Sanchez Zugalde**, based on the [Flynt Framework](https://flyntwp.com/).  
This theme is part of my personal portfolio and demonstrates modern WordPress development using **component-based architecture**, **ACF Pro**, and **Twig** templating.

---

## ✨ Overview

SanchezDevTheme is designed to provide a clean, maintainable foundation for professional WordPress projects.  
It follows modern PHP practices, SCSS architecture, and ES module-based JavaScript integration through Vite.

This project showcases:
- **Custom-built components** (e.g., About Me, Hero)
- **Flynt framework structure**
- **ACF field composition**
- **SCSS modular styles**
- **Optimized build process** with Vite
- **Accessible and performant** front-end design

---

## ⚙️ Requirements

| Dependency | Version |
|-------------|----------|
| [WordPress](https://wordpress.org/) | >= 6.1 |
| [Node.js](https://nodejs.org/en/) | = 20 |
| [Composer](https://getcomposer.org/download/) | >= 2.4 |
| [ACF Pro](https://www.advancedcustomfields.com/pro/) | >= 6.0 |

---

## 🚀 Installation

1. Clone the repository into your WordPress themes directory:

   ```bash
   cd wp-content/themes
   git clone git@github.com:JSanchezU/SanchezDevTheme.git
   ```

2. Configure the domain in `vite.config.js`:

   ```js
   const wordpressHost = 'http://your-local-site.test';
   ```

3. Install dependencies and build the theme:

   ```bash
   composer install
   npm install
   npm run build
   ```

4. Activate **SanchezDevTheme** in the WordPress admin panel.

---

## 💻 Development

Run the local development environment with live reload and asset watching:

```bash
npm start
```

All changes to files inside the `assets/` and `Components/` directories will automatically recompile.

---

## 🏗️ Build for Production

Before deploying to production, generate optimized files in the `/dist` directory:

```bash
npm run build
```

You can also skip linting for faster builds:

```bash
npm run build:production
```

---

## 🧩 Project Structure

```
SanchezDevTheme/
├── Components/          # Reusable Flynt components
│   ├── AboutMe/
│   └── Hero/
├── assets/              # Global JS, SCSS, and images
├── dist/                # Compiled build output
├── inc/                 # Custom theme logic (CPTs, ACF groups, etc.)
├── lib/                 # Flynt core setup & utilities
├── templates/           # Page templates (Twig)
├── vendor/              # Composer dependencies
├── functions.php        # Theme bootstrap
└── vite.config.js       # Vite configuration
```

---

## 🧱 Components

Each component follows Flynt’s modular approach:

```
ExampleComponent/
├── _style.scss
├── functions.php
├── index.twig
├── script.js
└── README.md
```

### Included Components
- **Hero** — Responsive header section with dynamic background and content  
- **AboutMe** — Custom section to introduce portfolio details, images, and text  
- **Core Flynt Blocks** — Default Flynt components such as Image, WYSIWYG, Slider, and Spacer

---

## 🧰 Advanced Custom Fields Integration

All components define their ACF layouts via `getACFLayout()` functions.  
Example:

```php
namespace Flynt\Components\Hero;

function getACFLayout()
{
    return [
        'name' => 'hero',
        'label' => __('Hero Section', 'flynt'),
        'sub_fields' => [
            [
                'label' => __('Title', 'flynt'),
                'name' => 'title',
                'type' => 'text',
                'required' => 1,
            ],
        ]
    ];
}
```

Field groups are composed in `/inc/fieldGroups/pageComponents.php`.

---

## 🪶 Twig & Timber Integration

All templates are rendered using [Twig](https://twig.symfony.com/) via [Timber](https://timber.github.io/docs/).  
You can call components dynamically inside your Twig templates:

```twig
{% for component in post.meta('pageComponents') %}
  {{ renderComponent(component) }}
{% endfor %}
```

This structure keeps the presentation layer clean, semantic, and easy to extend.

---

## 📦 Asset Pipeline (Vite)

Vite is used to bundle, serve, and hot-reload assets during development.  
It provides instant feedback when editing SCSS or JavaScript, and optimized builds for production.

---

## 🧾 License

This project is open-source under the [MIT License](LICENSE.md).

---

## 👨‍💻 Author

**Javier Sanchez Zugalde**  
Senior Web Developer – WordPress & Full Stack  
[GitHub](https://github.com/JSanchezU) · [LinkedIn](https://www.linkedin.com/in/developer-javier-sanchez/) · [Portfolio](https://sanchezwebdev.com/)

---

## 🤝 Contributing

Contributions, suggestions, and improvements are welcome.  
Feel free to open an issue or submit a pull request.

---

## 📈 Acknowledgments

Built on top of [Flynt](https://flyntwp.com/) by [Bleech](https://bleech.de/en/).  
Customized and extended for personal portfolio use by Javier Sanchez Zugalde.
