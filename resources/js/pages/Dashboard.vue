<script setup lang="ts">
import { ref, onMounted, watch } from 'vue'
import axios from 'axios'
import { Edit, Plus } from '@element-plus/icons-vue'

import AppLayout from '@/layouts/AppLayout.vue'
import { dashboard } from '@/routes'
import { type BreadcrumbItem } from '@/types'
import { Head } from '@inertiajs/vue3'

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Dashboard', href: dashboard().url },
]

// === CATEGORIES ===
const categories = ref<any[]>([])

const fetchCategories = async () => {
  try {
    const res = await axios.get('/categories')
    categories.value = res.data
  } catch (err) {
    console.error('Error cargando categorías', err)
  }
}

// === CATEGORY FORM ===
const dialogFormVisible = ref(false)
const form = ref({ id: null as number | null, name: '', image: null as File | null })
const formLabelWidth = '120px'

// Resetear formulario al cerrar modal
watch(dialogFormVisible, (val) => {
  if (!val) form.value = { id: null, name: '', image: null }
})

// === PRODUCT LIST MODAL ===
const dialogProductsVisible = ref(false)
const selectedCategory = ref<any>(null)
const products = ref<any[]>([])

const fetchProducts = async (categoryId: number) => {
  try {
    const res = await axios.get(`/categories/${categoryId}/products`)
    products.value = res.data
  } catch (err) {
    console.error('Error cargando productos', err)
    products.value = []
  }
}

const openProducts = (category: any) => {
  selectedCategory.value = category
  dialogProductsVisible.value = true
  fetchProducts(category.id)
}

// === PRODUCT ADD/EDIT MODAL ===
const dialogAddProductVisible = ref(false)
const productForm = ref({
  id: null as number | null,
  description: '',
  price: '' as string | number,
  image: null as File | null,
  category_id: null as number | null,
})
const productFormLabelWidth = '120px'

const resetProductForm = () => {
  productForm.value = { id: null, description: '', price: '', image: null, category_id: null }
}

// Resetear formulario al cerrar modal de producto
watch(dialogAddProductVisible, (val) => {
  if (!val) resetProductForm()
})

const openAddProduct = (category: any) => {
  resetProductForm()
  productForm.value.category_id = category.id
  selectedCategory.value = category
  dialogAddProductVisible.value = true
}

const openEditProduct = (product: any) => {
  productForm.value.id = product.id
  productForm.value.description = product.description
  productForm.value.price = product.price
  productForm.value.image = null
  productForm.value.category_id = product.category_id
  selectedCategory.value = categories.value.find((c: any) => c.id === product.category_id) || null
  dialogAddProductVisible.value = true
}

const addProduct = async () => {
  try {
    const fd = new FormData()
    fd.append('description', String(productForm.value.description))
    fd.append('price', String(productForm.value.price))
    fd.append('category_id', String(productForm.value.category_id))
    if (productForm.value.image) fd.append('image', productForm.value.image)

    const res = await axios.post('/products/store', fd, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })

    if (selectedCategory.value && selectedCategory.value.id === Number(res.data.category_id || productForm.value.category_id)) {
      await fetchProducts(selectedCategory.value.id)
    }

    dialogAddProductVisible.value = false
    resetProductForm()
  } catch (err) {
    console.error('Error al añadir producto', err)
  }
}

const updateProduct = async () => {
  try {
    if (!productForm.value.id) return
    const fd = new FormData()
    fd.append('description', String(productForm.value.description))
    fd.append('price', String(productForm.value.price))
    if (productForm.value.image) fd.append('image', productForm.value.image)
    fd.append('_method', 'PUT')

    await axios.post(`/products/${productForm.value.id}`, fd, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })

    if (selectedCategory.value) await fetchProducts(selectedCategory.value.id)

    dialogAddProductVisible.value = false
    resetProductForm()
  } catch (err) {
    console.error('Error al actualizar producto', err)
  }
}

const removeProduct = async (product: any) => {
  try {
    if (!confirm(`¿Eliminar producto ${product.description}?`)) return
    await axios.delete(`/products/${product.id}`)
    if (selectedCategory.value) await fetchProducts(selectedCategory.value.id)
  } catch (err) {
    console.error('Error al eliminar producto', err)
  }
}

// === ADD CATEGORY ===
const add = async () => {
  try {
    const formData = new FormData()
    formData.append('name', form.value.name)
    if (form.value.image) formData.append('image', form.value.image)

    const res = await axios.post('/categories/store', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })

    categories.value.push(res.data)
    dialogFormVisible.value = false
    form.value = { id: null, name: '', image: null }
  } catch (err) {
    console.error('Error al añadir categoría', err)
  }
}

// === EDIT CATEGORY ===
const edit = (category: any) => {
  form.value.id = category.id
  form.value.name = category.name
  form.value.image = null
  dialogFormVisible.value = true
}

const update = async () => {
  try {
    if (!form.value.id) return
    const formData = new FormData()
    formData.append('name', form.value.name)
    if (form.value.image) formData.append('image', form.value.image)
    formData.append('_method', 'PUT')

    const res = await axios.post(`/categories/${form.value.id}`, formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })

    const index = categories.value.findIndex(c => c.id === form.value.id)
    if (index !== -1) categories.value[index] = res.data

    dialogFormVisible.value = false
    form.value = { id: null, name: '', image: null }
  } catch (err) {
    console.error('Error al actualizar categoría', err)
  }
}

onMounted(fetchCategories)
</script>

<template>
  <Head title="INICIO" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div>
      <h2 class="text-xl font-bold mb-4 text-center">
        Categorías
        <el-button type="primary" @click="dialogFormVisible = true" class="ml-2">
          + Añadir
        </el-button>
      </h2>
    </div>

    <!-- FORM MODAL (CATEGORÍA) -->
    <el-dialog
      :title="form.id ? 'Editar Categoría' : 'Añadir Categoría'"
      v-model="dialogFormVisible"
      width="500px"
    >
      <el-form :model="form">
        <el-form-item label="Nombre" :label-width="formLabelWidth">
          <el-input v-model="form.name" placeholder="Nombre de la categoría" />
        </el-form-item>

        <el-form-item label="Imagen" :label-width="formLabelWidth">
          <input type="file" @change="e => (form.image = e.target.files[0])" accept="image/*" />
        </el-form-item>
      </el-form>

      <template #footer>
        <el-button @click="dialogFormVisible = false">Cancelar</el-button>
        <el-button type="primary" @click="form.id ? update() : add()">
          {{ form.id ? 'Actualizar' : 'Guardar' }}
        </el-button>
      </template>
    </el-dialog>

    <!-- LISTADO DE CATEGORÍAS -->
    <div class="grid auto-rows-min gap-4 md:grid-cols-3 p-4">
      <div
        class="relative aspect-video overflow-hidden rounded-xl border bg-white shadow-md"
        v-for="category in categories"
        :key="category.id"
      >
        <el-button circle type="warning" class="absolute top-2 right-28" @click="edit(category)">
          <el-icon><Edit /></el-icon>
        </el-button>
        <el-button circle type="info" class="absolute top-2 right-12" @click="openProducts(category)">
          Ver
        </el-button>
        <el-button circle type="primary" class="absolute top-2 right-2" @click="openAddProduct(category)">
          <el-icon><Plus /></el-icon>
        </el-button>

        <div class="flex flex-col items-center justify-center h-full p-4">
          <h3 class="text-lg font-semibold mb-3 uppercase">{{ category.name }}</h3>
          <img
            v-if="category.image"
            :src="`/storage/${category.image}`"
            alt="category image"
            class="w-full h-40 object-cover rounded-lg border"
          />
        </div>
      </div>
    </div>

    <!-- MODAL DE PRODUCTOS (LISTA) -->
    <el-dialog v-model="dialogProductsVisible" :title="`Productos de ${selectedCategory?.name || ''}`" width="900px">
      <div class="mb-4 flex justify-between items-center">
        <div><strong>Categoría:</strong> {{ selectedCategory?.name }}</div>
        <el-button type="primary" @click="openAddProduct(selectedCategory)">+ Añadir producto</el-button>
      </div>

      <el-table :data="products" style="width: 100%">
        <el-table-column prop="id" label="ID" width="80" />
        <el-table-column prop="description" label="Descripción" />
        <el-table-column prop="price" label="Precio" width="120" />
        <el-table-column label="Imagen" width="150">
          <template #default="scope">
            <img v-if="scope.row.image" :src="`/storage/${scope.row.image}`" class="w-20 h-12 object-cover rounded" />
          </template>
        </el-table-column>
        <el-table-column label="Acciones" width="220">
          <template #default="scope">
            <el-button size="small" type="primary" @click="openEditProduct(scope.row)">Editar</el-button>
            <el-button size="small" type="danger" @click="removeProduct(scope.row)">Eliminar</el-button>
          </template>
        </el-table-column>
      </el-table>
    </el-dialog>

    <!-- MODAL AÑADIR / EDITAR PRODUCTO -->
    <el-dialog v-model="dialogAddProductVisible" :title="productForm.id ? 'Editar Producto' : 'Añadir Producto'" width="600px">
      <el-form :model="productForm">
        <el-form-item label="Descripción" :label-width="productFormLabelWidth">
          <el-input v-model="productForm.description" />
        </el-form-item>

        <el-form-item label="Precio" :label-width="productFormLabelWidth">
          <el-input v-model="productForm.price" type="number" />
        </el-form-item>

        <el-form-item label="Imagen" :label-width="productFormLabelWidth">
          <input type="file" @change="e => (productForm.image = e.target.files[0])" accept="image/*" />
        </el-form-item>

        <el-form-item label="Categoría" :label-width="productFormLabelWidth">
          <el-input v-model="productForm.category_id" disabled />
        </el-form-item>
      </el-form>

      <template #footer>
        <el-button @click="dialogAddProductVisible = false">Cancelar</el-button>
        <el-button type="primary" @click="productForm.id ? updateProduct() : addProduct()">
          {{ productForm.id ? 'Actualizar' : 'Guardar' }}
        </el-button>
      </template>
    </el-dialog>
  </AppLayout>
</template>
