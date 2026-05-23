# Guide de Référence de Style - AZIR

Documentation complète du style visuel et de l'architecture UI du projet AZIR.

---

## 1. Palette de Couleurs

### Couleurs Principales

```css
/* Bleu (Navigation & Sidebar) */
--blue-600: #2563eb    /* Backgrounds primaires */
--blue-700: #1d4ed8    /* Sidebar admin */

/* Rouge (Actions destructives) */
--red-500: #ef4444     /* Hover danger */
--red-600: #dc2626     /* Bouton danger */
--red-700: #b91c1c     /* Active danger */

/* Indigo (Focus & Accents) */
--indigo-400: #818cf8  /* Border active */
--indigo-500: #6366f1  /* Focus ring */
--indigo-600: #4f46e5  /* Checkbox active */
```

### Nuances de Gris

```css
--gray-100: #f3f4f6    /* Background pages */
--gray-200: #e5e7eb    /* Borders secondaires */
--gray-300: #d1d5db    /* Borders inputs */
--gray-400: #9ca3af    /* Icons inactifs */
--gray-500: #6b7280    /* Text secondaire */
--gray-600: #4b5563    /* Text tertiaire */
--gray-700: #374151    /* Text labels */
--gray-800: #1f2937    /* Boutons primaires */
--gray-900: #111827    /* Text principal */
```

---

## 2. Structure du Dashboard

### Layout Principal

```html
<!-- Structure Flex avec Sidebar -->
<div class="flex">
    <!-- Sidebar fixe -->
    <aside class="w-64 bg-blue-700 text-white h-screen p-4">
        <!-- Navigation -->
    </aside>
    
    <!-- Contenu principal -->
    <main class="flex-1 p-6">
        <!-- Contenu de la page -->
    </main>
</div>
```

**Caractéristiques :**
- Sidebar : `w-64` (256px), hauteur plein écran (`h-screen`)
- Couleur sidebar : `bg-blue-700`, texte blanc
- Padding sidebar : `p-4` (1rem)
- Contenu principal : `flex-1`, padding `p-6` (1.5rem)

### Header/Navigation

```html
<!-- Navigation horizontale -->
<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Contenu navigation -->
        </div>
    </div>
</nav>
```

**Spécifications :**
- Hauteur : `h-16` (4rem)
- Background : `bg-white`
- Border : `border-b border-gray-100`
- Container max : `max-w-7xl mx-auto`
- Padding responsive : `px-4 sm:px-6 lg:px-8`

### Header Alternatif (Admin)

```html
<!-- Header avec gradient -->
<header class="p-6 shadow-lg flex justify-between items-center bg-opacity-80 bg-black">
    <!-- Contenu header -->
</header>
<body class="bg-gradient-to-r from-blue-600 to-red-600 min-h-screen text-white">
```

---

## 3. Composants Principaux

### Cards

```html
<!-- Card standard -->
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold">Titre</h2>
    <p class="text-gray-600">Description</p>
</div>

<!-- Card avec shadow-sm -->
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 text-gray-900">
        Contenu
    </div>
</div>
```

**Propriétés communes :**
- Background : `bg-white`
- Ombres : `shadow`, `shadow-sm`, `shadow-lg`
- Border radius : `rounded-lg` (0.5rem)
- Padding : `p-6` (1.5rem) ou `p-4` (1rem)
- Overflow : `overflow-hidden` (pour contenu)

### Boutons

#### Bouton Primaire

```html
<button class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
    Bouton
</button>
```

**États :**
- Normal : `bg-gray-800`
- Hover : `bg-gray-700`
- Focus : `bg-gray-700`, `focus:ring-2 focus:ring-indigo-500`
- Active : `bg-gray-900`

#### Bouton Secondaire

```html
<button class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
    Bouton
</button>
```

**États :**
- Normal : `bg-white`, `border-gray-300`, `shadow-sm`
- Hover : `bg-gray-50`
- Disabled : `opacity-25`

#### Bouton Danger

```html
<button class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
    Supprimer
</button>
```

**États :**
- Normal : `bg-red-600`
- Hover : `bg-red-500`
- Active : `bg-red-700`
- Focus ring : `focus:ring-red-500`

**Propriétés communes à tous les boutons :**
- Display : `inline-flex items-center`
- Padding : `px-4 py-2`
- Border radius : `rounded-md`
- Font : `font-semibold text-xs uppercase tracking-widest`
- Transition : `transition ease-in-out duration-150`

### Inputs

```html
<input class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
```

**Caractéristiques :**
- Border : `border-gray-300`
- Focus border : `focus:border-indigo-500`
- Focus ring : `focus:ring-indigo-500`
- Border radius : `rounded-md`
- Ombre : `shadow-sm`

### Labels

```html
<label class="block font-medium text-sm text-gray-700">
    Label
</label>
```

**Style :**
- Display : `block`
- Font : `font-medium text-sm`
- Couleur : `text-gray-700`

### Messages d'Erreur

```html
<ul class="text-sm text-red-600 space-y-1">
    <li>Message d'erreur</li>
</ul>
```

**Style :**
- Taille : `text-sm`
- Couleur : `text-red-600`
- Espacement : `space-y-1`

### Navigation Links

```html
<!-- Link actif -->
<a class="inline-flex items-center px-1 pt-1 border-b-2 border-indigo-400 text-sm font-medium leading-5 text-gray-900 focus:outline-none focus:border-indigo-700 transition duration-150 ease-in-out">
    Dashboard
</a>

<!-- Link inactif -->
<a class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
    Link
</a>
```

**États :**
- Actif : `border-indigo-400`, `text-gray-900`
- Inactif : `border-transparent`, `text-gray-500`
- Hover : `text-gray-700`, `border-gray-300`

### Liens Sidebar

```html
<a href="#" class="block hover:bg-blue-600 px-3 py-2 rounded">
    Menu Item
</a>
```

**Style :**
- Display : `block`
- Hover : `hover:bg-blue-600`
- Padding : `px-3 py-2`
- Border radius : `rounded`

### Dropdown

```html
<div class="relative" x-data="{ open: false }">
    <!-- Trigger -->
    <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
        Menu
    </button>
    
    <!-- Content -->
    <div class="absolute z-50 mt-2 w-48 rounded-md shadow-lg">
        <div class="rounded-md ring-1 ring-black ring-opacity-5 py-1 bg-white">
            <!-- Items -->
        </div>
    </div>
</div>
```

**Caractéristiques :**
- Position : `absolute z-50`
- Margin top : `mt-2`
- Largeur : `w-48`
- Ombre : `shadow-lg`
- Ring : `ring-1 ring-black ring-opacity-5`

### Modal

```html
<!-- Overlay -->
<div class="fixed inset-0 overflow-y-auto px-4 py-6 sm:px-0 z-50">
    <!-- Background -->
    <div class="fixed inset-0 transform transition-all">
        <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
    </div>
    
    <!-- Content -->
    <div class="mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full sm:max-w-2xl sm:mx-auto">
        <!-- Modal content -->
    </div>
</div>
```

**Spécifications :**
- Position : `fixed inset-0 z-50`
- Overlay : `bg-gray-500 opacity-75`
- Content : `bg-white rounded-lg shadow-xl`
- Max width : `sm:max-w-2xl`
- Transitions : `ease-out duration-300` (enter), `ease-in duration-200` (leave)

---

## 4. Classes Tailwind Fréquentes

### Spacing

```css
/* Padding */
p-4     /* 1rem - Containers standards */
p-6     /* 1.5rem - Cards */
py-12   /* 3rem vertical - Sections */
px-4    /* 1rem horizontal - Mobile */
sm:px-6 /* 1.5rem - Tablet */
lg:px-8 /* 2rem - Desktop */

/* Margin */
mb-4    /* 1rem - Espacement entre éléments */
mb-6    /* 1.5rem - Espacement sections */
mt-1    /* 0.25rem - Petit espacement */
mt-4    /* 1rem - Espacement moyen */

/* Space between */
space-y-1  /* 0.25rem - Lists serrées */
space-y-4  /* 1rem - Sections */
space-y-6  /* 1.5rem - Cards */
space-x-8  /* 2rem - Navigation horizontale */
```

### Border Radius

```css
rounded      /* 0.25rem - Éléments petits */
rounded-md   /* 0.375rem - Boutons, inputs */
rounded-lg   /* 0.5rem - Cards, modals */
sm:rounded-lg /* Responsive - Cards sur desktop */
```

### Shadows

```css
shadow-sm /* Subtile - Inputs, boutons secondaires */
shadow    /* Standard - Cards */
shadow-lg /* Prononcée - Dropdowns, headers */
shadow-xl /* Forte - Modals */
```

### Transitions

```css
/* Standard */
transition ease-in-out duration-150

/* Animations modales */
transition ease-out duration-300  /* Enter */
transition ease-in duration-200   /* Leave */

/* Dropdown */
transition ease-out duration-200  /* Enter */
transition ease-in duration-75    /* Leave */
```

### Typography

```css
/* Tailles */
text-xs   /* 0.75rem - Boutons */
text-sm   /* 0.875rem - Labels, inputs */
text-base /* 1rem - Texte courant */
text-xl   /* 1.25rem - Titres cards */
text-2xl  /* 1.5rem - Titres sections */
text-3xl  /* 1.875rem - Titres principaux */

/* Weights */
font-medium   /* 500 - Labels */
font-semibold /* 600 - Titres */
font-bold     /* 700 - Headers */

/* Autres */
uppercase        /* Boutons */
tracking-widest  /* Boutons */
leading-tight    /* Headers */
leading-5        /* Navigation */
antialiased      /* Body */
```

### Responsive Breakpoints

```css
/* Mobile first */
sm:  /* 640px */
md:  /* 768px */
lg:  /* 1024px */

/* Exemples d'utilisation */
grid-cols-1 md:grid-cols-3  /* 1 col mobile, 3 desktop */
px-4 sm:px-6 lg:px-8        /* Padding responsive */
hidden sm:flex              /* Caché mobile, visible desktop */
```

---

## 5. Style Général

### Container Patterns

```html
<!-- Container principal -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Content -->
</div>

<!-- Container sections -->
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Content -->
    </div>
</div>

<!-- Container restreint -->
<div class="max-w-xl">
    <!-- Forms, contenu étroit -->
</div>
```

**Max widths standards :**
- `max-w-7xl` : Container principal (80rem / 1280px)
- `max-w-2xl` : Modals (42rem / 672px)
- `max-w-xl` : Forms (36rem / 576px)
- `max-w-md` : Cards auth (28rem / 448px)

### Grid Layouts

```html
<!-- Grid responsive -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Items -->
</div>
```

**Gaps standards :**
- `gap-4` : 1rem
- `gap-6` : 1.5rem

### Focus States

Toujours inclure :
```css
focus:outline-none          /* Retire outline par défaut */
focus:ring-2                /* Ring de focus */
focus:ring-indigo-500       /* Couleur du ring */
focus:ring-offset-2         /* Offset du ring */
```

---

## 6. Disposition des Pages Principales

### Page Authentification

```html
<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
        <!-- Logo -->
        <div>
            <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
            </a>
        </div>
        
        <!-- Form container -->
        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
            <!-- Form content -->
        </div>
    </div>
</body>
```

**Caractéristiques :**
- Centrage vertical et horizontal
- Logo 80x80px (`w-20 h-20`)
- Container form : `sm:max-w-md` (28rem)
- Background : `bg-gray-100`

### Dashboard Utilisateur

```html
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <!-- Content -->
            </div>
        </div>
    </div>
</div>
```

### Profile/Settings Page

```html
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <!-- Section 1 -->
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
            <div class="max-w-xl">
                <!-- Form -->
            </div>
        </div>
        
        <!-- Section 2 -->
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
            <div class="max-w-xl">
                <!-- Form -->
            </div>
        </div>
    </div>
</div>
```

**Pattern :**
- Sections empilées avec `space-y-6`
- Chaque section : card blanche avec padding responsive
- Contenu limité à `max-w-xl`

### Dashboard Admin

```html
<div class="flex">
    <!-- Sidebar navigation -->
    <aside class="w-64 bg-blue-700 text-white h-screen p-4">
        <h2 class="text-2xl font-bold mb-6">AZIR Admin</h2>
        <nav class="space-y-4">
            <a href="#" class="block hover:bg-blue-600 px-3 py-2 rounded">
                Dashboard
            </a>
            <!-- More links -->
        </nav>
    </aside>
    
    <!-- Main content -->
    <main class="flex-1 p-6">
        <h1 class="text-3xl font-bold mb-6">Tableau de bord</h1>
        
        <!-- Grid de cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold">Titre</h2>
                <p class="text-gray-600">Description</p>
            </div>
            <!-- More cards -->
        </div>
    </main>
</div>
```

---

## 7. Extraits de Code Clés

### Formulaire Complet

```html
<form method="POST" action="/submit">
    @csrf
    
    <!-- Input group -->
    <div>
        <label class="block font-medium text-sm text-gray-700">
            Email
        </label>
        <input 
            type="email" 
            class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
            required
        />
        <ul class="text-sm text-red-600 space-y-1 mt-2">
            <li>Message d'erreur</li>
        </ul>
    </div>
    
    <!-- Checkbox -->
    <div class="block mt-4">
        <label class="inline-flex items-center">
            <input 
                type="checkbox" 
                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
            />
            <span class="ms-2 text-sm text-gray-600">Remember me</span>
        </label>
    </div>
    
    <!-- Actions -->
    <div class="flex items-center justify-end mt-4">
        <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            Lien secondaire
        </a>
        
        <button class="ms-3 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
            Envoyer
        </button>
    </div>
</form>
```

### Card Statistiques

```html
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-600">Titre Métrique</p>
            <p class="mt-2 text-3xl font-semibold text-gray-900">1,234</p>
        </div>
        <div class="p-3 bg-blue-100 rounded-full">
            <!-- Icon SVG -->
        </div>
    </div>
    <div class="mt-4">
        <span class="text-sm text-green-600">+12.5%</span>
        <span class="text-sm text-gray-600">vs mois dernier</span>
    </div>
</div>
```

### Header avec Actions

```html
<header class="bg-white shadow">
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Titre de la Page
            </h2>
            <div class="flex space-x-3">
                <button class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">
                    Annuler
                </button>
                <button class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Enregistrer
                </button>
            </div>
        </div>
    </div>
</header>
```

### Tableau

```html
<div class="bg-white shadow sm:rounded-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Nom
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Email
                </th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Actions
                </th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                    John Doe
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    john@example.com
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <a href="#" class="text-indigo-600 hover:text-indigo-900">Modifier</a>
                </td>
            </tr>
        </tbody>
    </table>
</div>
```

### Badge/Status

```html
<!-- Success -->
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
    Actif
</span>

<!-- Warning -->
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
    En attente
</span>

<!-- Danger -->
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
    Inactif
</span>

<!-- Info -->
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
    Nouveau
</span>
```

---

## 8. Responsive Design

### Patterns Courants

```html
<!-- Navigation responsive -->
<div class="hidden sm:flex">
    <!-- Desktop navigation -->
</div>
<div class="flex sm:hidden">
    <!-- Mobile navigation -->
</div>

<!-- Grid responsive -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
    <!-- Items -->
</div>

<!-- Padding responsive -->
<div class="p-4 sm:p-8">
    <!-- Content -->
</div>

<!-- Text responsive -->
<h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold">
    Titre
</h1>
```

---

## 9. États Interactifs

### Hover States

```css
/* Backgrounds */
hover:bg-gray-50     /* Subtle - Rows */
hover:bg-gray-700    /* Boutons foncés */
hover:bg-blue-600    /* Sidebar */

/* Text */
hover:text-gray-700  /* Links */
hover:text-gray-900  /* Links important */

/* Borders */
hover:border-gray-300 /* Navigation */
```

### Active States

```css
active:bg-gray-900   /* Boutons primaires */
active:bg-red-700    /* Boutons danger */
```

### Disabled States

```css
disabled:opacity-25  /* Boutons */
opacity-75          /* Overlays */
```

---

## 10. Animations & Transitions

### Alpine.js Transitions (Modals, Dropdowns)

```html
<!-- Enter -->
x-transition:enter="ease-out duration-300"
x-transition:enter-start="opacity-0 scale-95"
x-transition:enter-end="opacity-100 scale-100"

<!-- Leave -->
x-transition:leave="ease-in duration-200"
x-transition:leave-start="opacity-100 scale-100"
x-transition:leave-end="opacity-0 scale-95"
```

### CSS Transitions

```css
transition ease-in-out duration-150  /* Standard */
transition duration-150 ease-in-out  /* Alternative */
```

---

## Notes d'Implémentation

1. **Framework CSS** : Tailwind CSS 3.x avec plugin @tailwindcss/forms
2. **JavaScript** : Alpine.js pour interactions (dropdowns, modals, navigation mobile)
3. **Police** : Figtree (Google Fonts via Bunny.net)
4. **Build** : Vite.js
5. **Anti-aliasing** : `antialiased` sur body pour texte lisse

### Configuration Tailwind

```javascript
theme: {
  extend: {
    fontFamily: {
      sans: ['Figtree', ...defaultTheme.fontFamily.sans],
    },
  },
}
```

---

**Dernière mise à jour** : 2026-04-30
**Projet** : AZIR - Plateforme d'annonces
**Framework** : Laravel + Tailwind CSS
