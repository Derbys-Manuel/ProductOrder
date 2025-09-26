<template>
    <Head title="Welcome">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800">
        <!-- Header -->
        <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md shadow-sm border-b dark:bg-gray-900/80 dark:border-gray-700">
            <div class="container mx-auto px-6 py-4">
                <nav class="flex items-center justify-between">
                    <div class="text-2xl font-bold text-gray-800 dark:text-white">
                        TiendaVirtual
                    </div>
                    <div class="flex items-center gap-3">
                        <Link :href="login()" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
                            Acceso Admin
                        </Link>
                        <!-- <Link :href="register()" class="px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
                            Registrarse
                        </Link> -->
                        <Link v-if="$page.props.auth.user" :href="dashboard()" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
                            Dashboard
                        </Link>
                    </div>
                </nav>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="container mx-auto px-6 py-12">
            <div class="grid lg:grid-cols-2 gap-8 mb-16">
                <!-- Video Section -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300">
                    <div class="p-8">
                        <h2 class="text-3xl font-bold text-gray-800 dark:text-white text-center mb-6">
                            ¿Quiénes Somos?
                        </h2>
                        <div class="relative">
                            <video 
                                src="/video/vi.mp4" 
                                controls 
                                class="w-full h-64 object-cover rounded-xl shadow-lg"
                                poster="/images/video-thumbnail.jpg"
                            ></video>
                        </div>
                    </div>
                </div>

                <!-- Products Section -->
                <div class="bg-gradient-to-r from-green-500 to-blue-600 rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300">
                    <div class="p-8 text-white">
                        <h2 class="text-3xl font-bold text-center mb-6">
                            ¡Tenemos los Mejores Productos!
                        </h2>
                        <div class="relative">
                            <img 
                                src="/image/ropas.jpg" 
                                alt="Mejores productos" 
                                class="w-full h-64 object-cover rounded-xl shadow-lg"
                            />
                            <div class="absolute inset-0 bg-black/20 rounded-xl flex items-center justify-center">
                                <div class="text-center">
                                    <div class="text-4xl font-bold mb-2">500+</div>
                                    <div class="text-lg">Productos Disponibles</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Categories Section -->
        <section class="container mx-auto px-6 pb-12">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-800 dark:text-white mb-4">
                    Nuestras Categorías
                </h2>
                <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                    Descubre nuestra amplia gama de productos organizados por categorías para facilitar tu búsqueda
                </p>
            </div>

            <!-- Selected Category (Centered) -->
            <div v-if="selectedCategory" class="mb-12">
                <div class="flex justify-center mb-8">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl overflow-hidden transform hover:scale-105 transition-all duration-300 border-4 border-blue-500">
                        <div class="relative p-6 text-center cursor-pointer" @click="closeCategory">
                            <img
                                v-if="selectedCategory.image"
                                :src="`/storage/${selectedCategory.image}`"
                                :alt="selectedCategory.name"
                                class="w-48 h-32 object-cover rounded-xl mx-auto mb-4 shadow-lg"
                            />
                            <h3 class="text-2xl font-bold text-gray-800 dark:text-white uppercase mb-2">
                                {{ selectedCategory.name }}
                            </h3>
                            <div class="text-blue-600 dark:text-blue-400 font-medium">
                                {{ products.length }} productos disponibles
                            </div>
                            <button class="mt-3 text-red-500 hover:text-red-700 font-medium">
                                Cerrar ✕
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 mb-12">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 text-center">
                        Productos de {{ selectedCategory.name }}
                    </h3>
                    <div v-if="loadingProducts" class="text-center py-12">
                        <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
                        <p class="mt-4 text-gray-600 dark:text-gray-300">Cargando productos...</p>
                    </div>
                    <div v-else-if="products.length === 0" class="text-center py-12">
                        <div class="text-gray-400 text-6xl mb-4">📦</div>
                        <p class="text-lg text-gray-600 dark:text-gray-300">No hay productos disponibles en esta categoría</p>
                    </div>
                    <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        <div 
                            v-for="product in products" 
                            :key="product.id"
                            class="bg-gray-50 dark:bg-gray-700 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group hover:scale-105"
                        >
                            <div class="relative">
                                <img
                                    v-if="product.image"
                                    :src="`/storage/${product.image}`"
                                    :alt="product.description"
                                    class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-300"
                                />
                                <div v-else class="w-full h-48 bg-gray-300 dark:bg-gray-600 flex items-center justify-center">
                                    <span class="text-gray-500 text-4xl">📷</span>
                                </div>
                                <div class="absolute top-2 right-2 bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-bold shadow-lg">
                                    ${{ parseFloat(product.price).toFixed(2) }}
                                </div>
                            </div>
                            <div class="p-4">
                                <h4 class="font-semibold text-gray-800 dark:text-white mb-2 line-clamp-2">
                                    {{ product.description }}
                                </h4>
                                <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200">
                                    Ver Detalles
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- All Categories Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                <div 
                    v-for="category in availableCategories" 
                    :key="category.id"
                    class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 group cursor-pointer transform hover:scale-105"
                    @click="selectCategory(category)"
                >
                    <div class="relative">
                        <img
                            v-if="category.image"
                            :src="`/storage/${category.image}`"
                            :alt="category.name"
                            class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-300"
                        />
                        <div v-else class="w-full h-48 bg-gradient-to-br from-blue-400 to-purple-600 flex items-center justify-center">
                            <span class="text-white text-6xl opacity-80">🏷️</span>
                        </div>
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-300 flex items-center justify-center">
                            <div class="bg-white/90 text-gray-800 px-4 py-2 rounded-full font-bold opacity-0 group-hover:opacity-100 transform translate-y-4 group-hover:translate-y-0 transition-all duration-300">
                                Ver Productos
                            </div>
                        </div>
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white uppercase group-hover:text-blue-600 transition-colors duration-300">
                            {{ category.name }}
                        </h3>
                        <div class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                            Haz clic para ver productos
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-12 mt-16">
            <div class="container mx-auto px-6 text-center">
                <div class="text-2xl font-bold mb-4">TiendaVirtual</div>
                <p class="text-gray-300 max-w-2xl mx-auto">
                    Tu destino favorito para encontrar los mejores productos al mejor precio. 
                    Calidad garantizada y envío rápido a todo el país.
                </p>
                <div class="mt-8 text-gray-400">
                    © 2025 TiendaVirtual. Todos los derechos reservados.
                </div>
            </div>
        </footer>
    </div>
</template>

<script>
import { dashboard, login, register } from '@/routes';
import { Head, Link } from '@inertiajs/vue3';
import axios from 'axios';

export default {
    components: { Head, Link },
    data() {
        return {
            categories: [],
            selectedCategory: null,
            products: [],
            loadingProducts: false,
            dashboard,
            login,
            register
        }
    },
    computed: {
        availableCategories() {
            if (!this.selectedCategory) {
                return this.categories;
            }
            return this.categories.filter(cat => cat.id !== this.selectedCategory.id);
        }
    },
    mounted() {
        this.categoryRecords();
    },
    methods: {
        async categoryRecords() {
            try {
                const res = await axios.get('/categories');
                this.categories = res.data;
            } catch (err) {
                console.log('err', err);
            }
        },
        
        async selectCategory(category) {
            this.selectedCategory = category;
            this.loadingProducts = true;
            this.products = [];
            
            try {
                const res = await axios.get(`/categories/${category.id}/products`);
                this.products = res.data;
            } catch (err) {
                console.error('Error cargando productos:', err);
                this.products = [];
            } finally {
                this.loadingProducts = false;
            }
            
            // Scroll suave hacia la categoría seleccionada
            this.$nextTick(() => {
                const element = document.querySelector('.container');
                if (element) {
                    element.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        },
        
        closeCategory() {
            this.selectedCategory = null;
            this.products = [];
        }
    }
}
</script>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Animaciones adicionales */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.container > * {
    animation: fadeInUp 0.6s ease-out;
}

/* Efectos de hover mejorados */
.group:hover .group-hover\:scale-110 {
    transform: scale(1.1);
}

.group:hover .group-hover\:scale-105 {
    transform: scale(1.05);
}

/* Responsive adjustments */
@media (max-width: 640px) {
    .grid-cols-1 {
        grid-template-columns: repeat(1, minmax(0, 1fr));
    }
}

@media (min-width: 641px) and (max-width: 1024px) {
    .sm\:grid-cols-2 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
</style>