<template>
    <div class="min-vh-100 bg-light">
        <!-- Header -->
        <header class="bg-white shadow-sm border-bottom">
            <div class="container-fluid">
                <div class="row align-items-center py-3">
                    <div class="col">
                        <h1 class="h3 mb-0 text-dark fw-bold">GymLink</h1>
                        <span class="text-muted small">Australia's Fitness Comparison Platform</span>
                    </div>
                    <div class="col-auto">
                        <button @click="openModal" class="btn btn-primary">
                            Get Recommendations
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container-fluid py-4">
            <!-- Search Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="bg-gradient-primary text-white rounded-4 p-4 shadow-lg">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold mb-2">
                                <i class="bi bi-search me-2"></i>Smart Search
                            </h3>
                            <p class="mb-0 opacity-75">Find your perfect fitness match with natural language</p>
                        </div>
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <div class="input-group input-group-lg shadow-sm">
                                      <span class="input-group-text bg-white border-0">
                                        <i class="bi bi-search text-primary"></i>
                                      </span>
                                    <input
                                        v-model="searchQuery"
                                        @keyup.enter="search"
                                        type="text"
                                        class="form-control border-0 text-truncate"
                                        placeholder="Find Yoga in Sydney, cheap gym with sauna, boxing near me..."
                                    />
                                    <button @click="search" class="btn btn-warning px-4">
                                        Search
                                    </button>
                                </div>
                                <div class="mt-3 text-center">
                                    <small class="opacity-75">Try: "cheap yoga" • "gym with sauna" • "boxing near me" •
                                        "pilates under $40"</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="bg-white rounded-4 shadow-sm border border-2 border-light">
                        <div class="p-4 border-bottom">
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="fw-bold text-dark mb-0">
                                    <i class="bi bi-sliders text-info me-2"></i>Refine Your Search
                                </h4>
                                <button @click="clearFilters" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-arrow-clockwise me-1"></i>Reset
                                </button>
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="row g-4">
                                <div class="col-lg-3 col-md-6">
                                    <div class="d-flex flex-column">
                                        <label class="form-label fw-semibold text-dark mb-2">
                                            <i class="bi bi-tag-fill text-info me-1"></i>Category
                                        </label>
                                        <select v-model="filters.category" @change="loadBusinesses"
                                                class="form-select border-2">
                                            <option value="all">All Categories</option>
                                            <option v-for="category in categories" :key="category" :value="category">
                                                {{ category }}
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-6">
                                    <div class="d-flex flex-column">
                                        <label class="form-label fw-semibold text-dark mb-2">
                                            <i class="bi bi-heart-fill text-danger me-1"></i>Vibe
                                        </label>
                                        <select v-model="filters.vibe" @change="loadBusinesses"
                                                class="form-select border-2">
                                            <option value="all">All Vibes</option>
                                            <option v-for="vibe in vibes" :key="vibe" :value="vibe">
                                                {{ vibe }}
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-6">
                                    <div class="d-flex flex-column">
                                        <label class="form-label fw-semibold text-dark mb-2">
                                            <i class="bi bi-currency-dollar text-success me-1"></i>Min Price
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-2">$</span>
                                            <input
                                                v-model.number="filters.minPrice"
                                                @input="handlePriceInput"
                                                name="minPrice"
                                                type="number"
                                                class="form-control border-2"
                                                placeholder="30"
                                                min="0"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-6">
                                    <div class="d-flex flex-column">
                                        <label class="form-label fw-semibold text-dark mb-2">
                                            <i class="bi bi-currency-dollar text-success me-1"></i>Max Price
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-2">$</span>
                                            <input
                                                v-model.number="filters.maxPrice"
                                                @input="handlePriceInput"
                                                name="maxPrice"
                                                type="number"
                                                class="form-control border-2"
                                                placeholder="60"
                                                min="0"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Results Header -->
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <h2 class="h5 text-dark mb-0">{{ businesses.length }} fitness businesses found</h2>
                <div class="btn-group" role="group">
                    <button 
                        @click="viewMode = 'cards'" 
                        :class="['btn', viewMode === 'cards' ? 'btn-primary' : 'btn-outline-primary']"
                        type="button"
                    >
                        <i class="bi bi-grid-3x3-gap me-1"></i>Cards
                    </button>
                    <button 
                        @click="viewMode = 'table'" 
                        :class="['btn', viewMode === 'table' ? 'btn-primary' : 'btn-outline-primary']"
                        type="button"
                    >
                        <i class="bi bi-table me-1"></i>Compare
                    </button>
                </div>
            </div>

            <!-- Business Cards View -->
            <div v-if="viewMode === 'cards'" class="row g-4">
                <div v-for="business in businesses" :key="business.id" class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <div class="d-flex gap-2">
                                        <h5 class="card-title mb-1">{{ business.name }}</h5>
                                        <div class="d-flex align-items-center">
                                            <span class="text-warning">★</span>
                                            <span class="ms-1 small text-muted">{{ business.rating }}</span>
                                        </div>
                                    </div>
                                    <p class="card-text text-muted small mb-0">{{ business.category }} •
                                        {{ business.location }}</p>
                                </div>
                                <div class="text-end">
                                    <div class="h4 text-primary mb-0">${{ business.price }}</div>
                                    <div class="small text-muted">per week</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <span class="badge bg-secondary">{{ business.vibe }}</span>
                            </div>

                            <p class="card-text text-muted small mb-3">{{ business.description }}</p>

                            <div>
                                <h6 class="small fw-medium text-dark mb-2">Services:</h6>
                                <div class="d-flex flex-wrap gap-1">
                                  <span v-for="service in business.services" :key="service" class="badge bg-primary">
                                    {{ service }}
                                  </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Compare View -->
            <div v-if="viewMode === 'table'" class="bg-white rounded-4 shadow-sm border border-2 border-light">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 fw-semibold text-dark">Business</th>
                                <th class="border-0 fw-semibold text-dark">Category</th>
                                <th class="border-0 fw-semibold text-dark">Location</th>
                                <th class="border-0 fw-semibold text-dark">Price/Week</th>
                                <th class="border-0 fw-semibold text-dark">Rating</th>
                                <th class="border-0 fw-semibold text-dark">Vibe</th>
                                <th class="border-0 fw-semibold text-dark">Services</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="business in businesses" :key="business.id" class="align-middle">
                                <td class="border-0">
                                    <div>
                                        <h6 class="mb-1 fw-semibold text-dark">{{ business.name }}</h6>
                                        <p class="text-muted small mb-0">{{ business.description }}</p>
                                    </div>
                                </td>
                                <td class="border-0">
                                    <span class="badge bg-info">{{ business.category }}</span>
                                </td>
                                <td class="border-0 text-muted">{{ business.location }}</td>
                                <td class="border-0">
                                    <div class="fw-bold text-primary">${{ business.price }}</div>
                                </td>
                                <td class="border-0">
                                    <div class="d-flex align-items-center">
                                        <span class="text-warning me-1">★</span>
                                        <span class="fw-medium">{{ business.rating }}</span>
                                    </div>
                                </td>
                                <td class="border-0">
                                    <span class="badge bg-secondary">{{ business.vibe }}</span>
                                </td>
                                <td class="border-0">
                                    <div class="d-flex flex-wrap gap-1">
                                        <span v-for="service in business.services" :key="service" class="badge bg-primary small">
                                            {{ service }}
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- No Results -->
            <div v-if="businesses.length === 0" class="text-center py-5">
                <div class="text-muted">No fitness businesses found matching your criteria.</div>
            </div>
        </main>

        <!-- Recommendation Modal -->
        <div ref="modal" class="modal fade" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Get Recommendations</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">What's your fitness goal?</label>
                            <select v-model="goals.goal" class="form-select">
                                <option value="">Select a goal</option>
                                <option value="weight-loss">Weight Loss</option>
                                <option value="muscle-gain">Muscle Gain</option>
                                <option value="flexibility">Flexibility</option>
                                <option value="stress-relief">Stress Relief</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Budget preference?</label>
                            <select v-model="goals.budget" class="form-select">
                                <option value="">Select budget</option>
                                <option value="budget">Budget-friendly ($30-40/week)</option>
                                <option value="mid-range">Mid-range ($40-50/week)</option>
                                <option value="premium">Premium ($50+/week)</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button @click="getRecommendations" class="btn btn-primary">Get Recommendations</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import {onMounted, ref, watch, computed} from 'vue'
import * as bootstrap from 'bootstrap/dist/js/bootstrap.bundle.min.js'

const businesses = ref([])
const categories = ref([])
const vibes = ref([])
const searchQuery = ref('')
const modal = ref(null)
const isModal = ref(null)
const goals = ref({goal: '', budget: ''})
const viewMode = ref('cards') // 'cards' or 'table'

const filters = ref({
    category: 'all',
    vibe: 'all',
    minPrice: null,
    maxPrice: null
})
let urlTimeout = null

const updateURL = () => {
    if (urlTimeout) clearTimeout(urlTimeout)
    
    urlTimeout = setTimeout(() => {
        const params = new URLSearchParams()
        
        if (filters.value.category !== 'all') params.append('category', filters.value.category)
        if (filters.value.vibe !== 'all') params.append('vibe', filters.value.vibe)
        if (filters.value.minPrice) params.append('minPrice', filters.value.minPrice)
        if (filters.value.maxPrice) params.append('maxPrice', filters.value.maxPrice)
        if (searchQuery.value) params.append('search', searchQuery.value)
        if (viewMode.value !== 'cards') params.append('view', viewMode.value)
        
        const newURL = params.toString() ? `?${params.toString()}` : window.location.pathname
        window.history.replaceState({}, '', newURL)
    }, 300)
}

const loadFromURL = () => {
    const params = new URLSearchParams(window.location.search)
    
    filters.value.category = params.get('category') || 'all'
    filters.value.vibe = params.get('vibe') || 'all'
    filters.value.minPrice = params.get('minPrice') ? parseInt(params.get('minPrice')) : null
    filters.value.maxPrice = params.get('maxPrice') ? parseInt(params.get('maxPrice')) : null
    searchQuery.value = params.get('search') || ''
    viewMode.value = params.get('view') || 'cards'
}

const loadBusinesses = async () => {
    try {
        const params = new URLSearchParams()
        if (filters.value.category !== 'all') params.append('category', filters.value.category)
        if (filters.value.vibe !== 'all') params.append('vibe', filters.value.vibe)
        if (filters.value.minPrice) params.append('min_price', filters.value.minPrice)
        if (filters.value.maxPrice) params.append('max_price', filters.value.maxPrice)

        const response = await fetch(`/businesses?${params}`)
        businesses.value = await response.json()
    } catch (error) {
        console.error('Error:', error)
    }
}

const search = async () => {
    if (!searchQuery.value.trim()) return

    try {
        const response = await fetch('/search', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({query: searchQuery.value})
        })
        businesses.value = await response.json()
        updateURL()
    } catch (error) {
        console.error('Error:', error)
    }
}

const clearFilters = () => {
    filters.value = {category: 'all', vibe: 'all', minPrice: null, maxPrice: null}
    searchQuery.value = ''
    viewMode.value = 'cards'
    loadBusinesses()
    updateURL()
}

let priceTimeout = null

const handlePriceInput = (event) => {
    if (event.target.value < 0) {
        event.target.value = 0
    }

    if (priceTimeout) {
        clearTimeout(priceTimeout)
    }

    priceTimeout = setTimeout(() => {
        loadBusinesses()
        updateURL()
    }, 500)
}

watch(filters, () => {
    updateURL()
}, { deep: true })

watch(viewMode, () => {
    updateURL()
})

const openModal = () => {
    isModal.value = new bootstrap.Modal(modal.value)
    isModal.value.show()
}

const getRecommendations = () => {
    let filtered = businesses.value

    if (goals.value.goal === 'weight-loss' || goals.value.goal === 'muscle-gain') {
        filtered = filtered.filter(b => b.category === 'Gym' || b.category === 'Boxing')
    } else if (goals.value.goal === 'flexibility' || goals.value.goal === 'stress-relief') {
        filtered = filtered.filter(b => b.category === 'Yoga' || b.category === 'Pilates')
    }

    if (goals.value.budget === 'budget') {
        filtered = filtered.filter(b => b.price <= 40)
    } else if (goals.value.budget === 'mid-range') {
        filtered = filtered.filter(b => b.price >= 40 && b.price <= 50)
    } else if (goals.value.budget === 'premium') {
        filtered = filtered.filter(b => b.price >= 50)
    }

    businesses.value = filtered.sort((a, b) => b.rating - a.rating).slice(0, 3)
    isModal.value.hide()
}

const loadFilters = async () => {
    try {
        const response = await fetch('/filters')
        const data = await response.json()
        categories.value = data.categories
        vibes.value = data.vibes
    } catch (error) {
        console.error('Error:', error)
    }
}

onMounted(() => {
    loadFromURL()
    loadBusinesses()
    loadFilters()
})
</script>
