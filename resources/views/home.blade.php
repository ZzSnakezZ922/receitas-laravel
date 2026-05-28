@extends('layouts.app')

@section('content')

<style>
    :root {
        --orange-50: #fff7ed;
        --orange-500: #f97316;
        --orange-600: #ea580c;
        --amber-600: #d97706;
    }

    body {
        background: linear-gradient(
            135deg,
            var(--orange-50) 0%,
            #ffffff 50%,
            #fffbeb 100%
        );
    }

    /* HEADER */
    .chef-icon {
        background: linear-gradient(
            135deg,
            var(--orange-500),
            var(--amber-600)
        );
    }

    /* CATEGORY */
    .category-card {
        transition: all 0.3s;
        cursor: pointer;
        border: 2px solid transparent;
        min-width: 120px;
        background: rgba(255,255,255,0.8);
        backdrop-filter: blur(10px);
    }

    .category-card:hover {
        transform: translateY(-5px);
        border-color: var(--orange-500);
        background: white;
    }

    .category-card.active {
        border-color: var(--orange-500);
        background: linear-gradient(
            135deg,
            var(--orange-500),
            var(--amber-600)
        );
        color: white;
    }

    /* RECIPE CARD */
    .recipe-card {
        transition: all 0.3s;
        border: 1px solid #e5e7eb;
        border-radius: 24px;
        overflow: hidden;
        backdrop-filter: blur(10px);
        background: rgba(255,255,255,0.95);
    }

    .recipe-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        border-color: var(--orange-500);
    }

    .recipe-card.featured {
        border: 2px solid var(--orange-500);
        position: relative;
    }

    .featured-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: var(--orange-500);
        color: white;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: bold;
        z-index: 20;
    }

    .recipe-image {
        height: 220px;
        width: 100%;
        object-fit: cover;
        transition: transform 0.4s;
    }

    .recipe-card:hover .recipe-image {
        transform: scale(1.08);
    }

    .favorite-btn {
        position: absolute;
        top: 12px;
        left: 12px;
        background: white;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        z-index: 20;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .favorite-btn:hover {
        transform: scale(1.1);
    }

    .favorite-btn.active {
        color: #ef4444;
    }

    .stars {
        color: #fbbf24;
    }

    .search-input {
        padding-left: 45px;
        border-radius: 16px;
    }

    .btn-primary-custom {
        background: linear-gradient(
            135deg,
            var(--orange-500),
            var(--amber-600)
        );
        border: none;
        transition: all 0.3s;
        border-radius: 14px;
    }

    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(249,115,22,0.3);
    }

    .glass-header {
        background: rgba(255,255,255,0.85);
        backdrop-filter: blur(12px);
    }
</style>

<div class="min-vh-100">

    <!-- HEADER -->
    <header class="glass-header border-bottom sticky-top" style="z-index:1000;">

        <div class="container py-3">

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">

                <div class="d-flex align-items-center gap-3">

                    <div class="chef-icon p-3 rounded-4 shadow">
                        <i class="bi bi-chef-hat fs-3 text-white"></i>
                    </div>

                    <div>
                        <h1 class="h2 fw-bold mb-0">
                            Sistema de Receitas
                        </h1>

                        <p class="text-muted small mb-0">
                            Descubra sabores incríveis
                        </p>
                    </div>

                </div>

                <div class="d-flex gap-2">

                    <a
                        href="{{ route('categories.index') }}"
                        class="btn btn-outline-secondary"
                    >
                        <i class="bi bi-people"></i>
                        Comunidade
                    </a>

                    @auth

                        <a
                            href="{{ route('recipes.create') }}"
                            class="btn btn-primary-custom text-white"
                        >
                            <i class="bi bi-plus-circle"></i>
                            Adicionar Receita
                        </a>

                    @else

                        <a
                            href="{{ route('login') }}"
                            class="btn btn-primary-custom text-white"
                        >
                            <i class="bi bi-box-arrow-in-right"></i>
                            Entrar
                        </a>

                    @endauth

                </div>

            </div>

            <!-- SEARCH -->
            <div class="row g-3">

                <div class="col-md-9">

                    <div class="position-relative">

                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>

                        <input
                            type="text"
                            id="searchInput"
                            class="form-control py-3 search-input"
                            placeholder="Buscar receitas, ingredientes, categorias..."
                        >

                    </div>

                </div>

                <div class="col-md-3">

                    <select id="sortSelect" class="form-select py-3 rounded-4">

                        <option value="popular">
                            🔥 Mais Popular
                        </option>

                        <option value="rating">
                            ⭐ Melhor Avaliação
                        </option>

                        <option value="time">
                            ⏱️ Tempo de Preparo
                        </option>

                    </select>

                </div>

            </div>

        </div>

    </header>

    <!-- MAIN -->
    <main class="container py-5">

        <!-- CATEGORIES -->
        <div class="mb-5">

            <div class="d-flex gap-3 flex-wrap" id="categoriesList">

                <div class="category-card text-center p-3 rounded-4 active" data-category="all">
                    <div class="fs-1">🍽️</div>
                    <div class="fw-bold small">Todas</div>
                </div>

                <div class="category-card text-center p-3 rounded-4" data-category="Italiana">
                    <div class="fs-1">🍝</div>
                    <div class="fw-bold small">Italiana</div>
                </div>

                <div class="category-card text-center p-3 rounded-4" data-category="Burgers">
                    <div class="fs-1">🍔</div>
                    <div class="fw-bold small">Burgers</div>
                </div>

                <div class="category-card text-center p-3 rounded-4" data-category="Asiática">
                    <div class="fs-1">🍜</div>
                    <div class="fw-bold small">Asiática</div>
                </div>

                <div class="category-card text-center p-3 rounded-4" data-category="Sobremesas">
                    <div class="fs-1">🍰</div>
                    <div class="fw-bold small">Sobremesas</div>
                </div>

                <div class="category-card text-center p-3 rounded-4" data-category="Saladas">
                    <div class="fs-1">🥗</div>
                    <div class="fw-bold small">Saladas</div>
                </div>

            </div>

        </div>

        <!-- FEATURED -->
        <div id="featuredSection" class="mb-5">

            <div class="d-flex align-items-center gap-2 mb-4">

                <i class="bi bi-fire fs-3 text-warning"></i>

                <h2 class="h3 fw-bold mb-0">
                    Receitas em Destaque
                </h2>

                <span class="badge bg-warning text-dark">
                    Trending
                </span>

            </div>

            <div class="row" id="featuredRecipes"></div>

        </div>

        <!-- ALL RECIPES -->
        <section>

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

                <h2 class="h3 fw-bold mb-0" id="sectionTitle">
                    Todas as Receitas
                </h2>

                <p class="text-muted mb-0" id="recipeCount">
                    0 receitas encontradas
                </p>

            </div>

            <div class="row" id="recipesGrid"></div>

        </section>

    </main>

</div>

<script>

// DADOS BACKEND
const recipesData = @json($recipes ?? []);

// RECEITAS
const allRecipes = recipesData.length ? recipesData.map(r => ({

    id: r.id,
    name: r.title,
    image: r.image || null,
    category: r.category?.name || 'Sem categoria',
    time: r.preparation_time
        ? `${r.preparation_time} min`
        : '30 min',

    difficulty: r.difficulty || 'Médio',
    rating: r.rating || 4.5,
    reviews: r.reviews_count || 0,
    featured: r.featured || false

})) : [

    {
        id: 1,
        name: "Risoto Especial",
        image: null,
        category: "Italiana",
        time: "45 min",
        difficulty: "Médio",
        rating: 4.8,
        reviews: 124,
        featured: true
    },

    {
        id: 2,
        name: "Hambúrguer Gourmet",
        image: null,
        category: "Burgers",
        time: "30 min",
        difficulty: "Fácil",
        rating: 4.9,
        reviews: 256,
        featured: true
    },

    {
        id: 3,
        name: "Ramen Autêntico",
        image: null,
        category: "Asiática",
        time: "60 min",
        difficulty: "Difícil",
        rating: 4.7,
        reviews: 89,
        featured: true
    },

    {
        id: 4,
        name: "Pasta Carbonara",
        image: null,
        category: "Italiana",
        time: "25 min",
        difficulty: "Médio",
        rating: 4.7,
        reviews: 289,
        featured: false
    },

    {
        id: 5,
        name: "Tigela de Açaí",
        image: null,
        category: "Sobremesas",
        time: "10 min",
        difficulty: "Fácil",
        rating: 4.5,
        reviews: 312,
        featured: false
    },

    {
        id: 6,
        name: "Salada Mediterrânea",
        image: null,
        category: "Saladas",
        time: "15 min",
        difficulty: "Fácil",
        rating: 4.6,
        reviews: 178,
        featured: false
    }

];

let currentCategory = "all";
let currentSort = "popular";

let favorites = JSON.parse(
    localStorage.getItem('favorites') || '[]'
);

// FAVORITOS
function saveFavorites() {
    localStorage.setItem(
        'favorites',
        JSON.stringify(favorites)
    );
}

function toggleFavorite(id) {

    const index = favorites.indexOf(id);

    if (index > -1) {
        favorites.splice(index, 1);
    } else {
        favorites.push(id);
    }

    saveFavorites();
    renderRecipes();
}

// IMAGENS REAIS
const foodImages = {

    "Risoto Especial":
        "https://images.unsplash.com/photo-1473093295043-cdd812d0e601?q=80&w=1200",

    "Hambúrguer Gourmet":
        "https://images.unsplash.com/photo-1568901346375-23c9450c58cd?q=80&w=1200",

    "Ramen Autêntico":
        "https://images.unsplash.com/photo-1557872943-16a5ac26437e?q=80&w=1200",

    "Pasta Carbonara":
        "https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?q=80&w=1200",

    "Tigela de Açaí":
        "https://images.unsplash.com/photo-1511690743698-d9d85f2fbf38?q=80&w=1200",

    "Salada Mediterrânea":
        "https://images.unsplash.com/photo-1546793665-c74683f339c1?q=80&w=1200"

};

// FILTRO
function renderRecipes() {

    let filtered = allRecipes.filter(recipe => {

        if (
            currentCategory !== "all" &&
            recipe.category !== currentCategory
        ) return false;

        const searchTerm =
            document.getElementById('searchInput')
            ?.value
            .toLowerCase() || '';

        if (
            searchTerm &&
            !recipe.name.toLowerCase().includes(searchTerm)
        ) return false;

        return true;

    });

    // SORT
    filtered.sort((a,b) => {

        if (currentSort === 'popular')
            return b.reviews - a.reviews;

        if (currentSort === 'rating')
            return b.rating - a.rating;

        if (currentSort === 'time')
            return parseInt(a.time) - parseInt(b.time);

        return 0;

    });

    const featured = filtered.filter(r => r.featured);
    const regular = filtered.filter(r => !r.featured);

    // FEATURED
    const featuredHtml = featured
        .map(recipe => createRecipeCard(recipe, true))
        .join('');

    document.getElementById('featuredRecipes').innerHTML =
        featuredHtml ||
        '<div class="col-12 text-center text-muted">Nenhuma receita em destaque</div>';

    // REGULAR
    const recipesHtml = regular
        .map(recipe => createRecipeCard(recipe, false))
        .join('');

    document.getElementById('recipesGrid').innerHTML =
        recipesHtml ||
        '<div class="col-12 text-center text-muted py-5">Nenhuma receita encontrada 😢</div>';

    document.getElementById('recipeCount').innerText =
        `${filtered.length} receitas encontradas`;

}

// CARD - FUNÇÃO CORRIGIDA COM O LINK CERTO
function createRecipeCard(recipe, isFeatured) {

    const isFavorite = favorites.includes(recipe.id);

    const defaultImage =
        "https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=1200";

    const imageUrl =
        recipe.image ||
        foodImages[recipe.name] ||
        defaultImage;

    return `

        <div class="col-md-6 col-lg-4 mb-4">

            <div class="card recipe-card h-100 ${isFeatured ? 'featured' : ''}">

                ${isFeatured
                    ? '<div class="featured-badge">🔥 Featured</div>'
                    : ''
                }

                <div class="position-relative overflow-hidden">

                    <img
                        src="${imageUrl}"
                        loading="lazy"
                        class="recipe-image"
                        alt="${recipe.name}"
                    >

                    <div
                        class="position-absolute bottom-0 start-0 w-100"
                        style="
                            height:60%;
                            background:linear-gradient(
                                transparent,
                                rgba(0,0,0,0.6)
                            );
                        ">
                    </div>

                    <div
                        class="favorite-btn ${isFavorite ? 'active' : ''}"
                        onclick="toggleFavorite(${recipe.id})"
                    >

                        <i class="bi bi-heart${isFavorite ? '-fill' : ''}"></i>

                    </div>

                </div>

                <div class="card-body p-4">

                    <h5 class="card-title fw-bold fs-4">
                        ${recipe.name}
                    </h5>

                    <div class="d-flex gap-3 mb-3 text-muted small">

                        <span>
                            <i class="bi bi-clock"></i>
                            ${recipe.time}
                        </span>

                        <span class="stars">
                            ⭐ ${recipe.rating}
                        </span>

                    </div>

                    <div class="d-flex gap-2 mb-3">

                        <span class="badge bg-secondary bg-opacity-10 text-dark px-3 py-2 rounded-pill">
                            ${recipe.category}
                        </span>

                        <span class="badge bg-info bg-opacity-10 text-dark px-3 py-2 rounded-pill">
                            ${recipe.difficulty}
                        </span>

                    </div>

                </div>

                <div class="card-footer bg-transparent border-0 p-4 pt-0">

                    <a
                        href="/recipes/${recipe.id}"
                        class="btn btn-primary-custom w-100 text-white py-3"
                    >

                        Ver Receita Completa →

                    </a>

                </div>

            </div>

        </div>

    `;
}

// CATEGORIAS
document.querySelectorAll('.category-card').forEach(card => {

    card.addEventListener('click', function() {

        document.querySelectorAll('.category-card')
            .forEach(c => c.classList.remove('active'));

        this.classList.add('active');

        currentCategory = this.dataset.category;

        renderRecipes();

    });

});

// SEARCH
document.getElementById('searchInput')
?.addEventListener('input', () => renderRecipes());

// SORT
document.getElementById('sortSelect')
?.addEventListener('change', (e) => {

    currentSort = e.target.value;

    renderRecipes();

});

// INIT
renderRecipes();

</script>

@endsection