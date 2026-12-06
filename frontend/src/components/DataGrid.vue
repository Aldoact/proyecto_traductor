
<template>
  <div class="datagrid-container">
    <!-- Barra superior -->
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
      <div class="search-box">
        <input
          v-model="searchQuery"
          type="text"
          class="form-control"
          placeholder="Buscar..."
          aria-label="Buscar registros"
        />
      </div>

      <div class="export-buttons d-flex gap-2">
        <button
          class="btn btn-outline-success btn-sm"
          type="button"
          @click="exportToExcel"
          :disabled="filteredData.length === 0"
        >
          <i class="bi bi-file-earmark-excel me-1"></i>
          Excel
        </button>

        <button
          class="btn btn-outline-danger btn-sm"
          type="button"
          @click="exportToPDF"
          :disabled="filteredData.length === 0"
        >
          <i class="bi bi-file-earmark-pdf me-1"></i>
          PDF
        </button>

        <slot name="extra-header-actions"></slot>
      </div>
    </div>

    <!-- Tabla -->
    <div class="table-responsive">
      <table class="table table-hover table-striped align-middle">
        <thead class="table-dark">
          <tr>
            <th
              v-for="col in columns"
              :key="col.key"
              :style="{
                cursor: col.sortable === false ? 'default' : 'pointer'
              }"
              @click="col.sortable !== false && sortBy(col.key)"
            >
              {{ col.label }}

              <span v-if="sortKey === col.key">
                {{ sortOrders[col.key] > 0 ? '▲' : '▼' }}
              </span>
            </th>

            <th v-if="$slots.actions" class="text-center">
              Acciones
            </th>
          </tr>
        </thead>

        <tbody>
          <tr v-if="paginatedData.length === 0">
            <td
              :colspan="columns.length + ($slots.actions ? 1 : 0)"
              class="text-center text-muted py-4"
            >
              No se encontraron registros.
            </td>
          </tr>

          <tr
            v-for="(item, index) in paginatedData"
            :key="item.id ?? index"
          >
            <td v-for="col in columns" :key="col.key">
              <slot
                v-if="$slots[`cell-${col.key}`]"
                :name="`cell-${col.key}`"
                :row="item"
                :value="item[col.key]"
              >
                {{ item[col.key] ?? '—' }}
              </slot>

              <template v-else>
                {{ item[col.key] ?? '—' }}
              </template>
            </td>

            <td v-if="$slots.actions" class="text-center">
              <slot name="actions" :row="item"></slot>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Paginación -->
    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
      <div class="text-muted small">
        Mostrando
        {{ filteredData.length === 0 ? 0 : startIndex + 1 }}
        a
        {{ Math.min(endIndex, filteredData.length) }}
        de {{ filteredData.length }} registros
      </div>

      <div class="d-flex align-items-center gap-2">
        <select
          v-model.number="pageSize"
          class="form-select form-select-sm"
          style="width: auto;"
          aria-label="Registros por página"
        >
          <option :value="5">5 por página</option>
          <option :value="10">10 por página</option>
          <option :value="25">25 por página</option>
          <option :value="50">50 por página</option>
        </select>

        <ul class="pagination pagination-sm mb-0">
          <li
            class="page-item"
            :class="{ disabled: currentPage === 1 }"
          >
            <button
              class="page-link"
              type="button"
              :disabled="currentPage === 1"
              @click="currentPage--"
            >
              Anterior
            </button>
          </li>

          <li
            v-for="page in totalPages"
            :key="page"
            class="page-item"
            :class="{ active: currentPage === page }"
          >
            <button
              class="page-link"
              type="button"
              @click="currentPage = page"
            >
              {{ page }}
            </button>
          </li>

          <li
            class="page-item"
            :class="{ disabled: currentPage >= totalPages }"
          >
            <button
              class="page-link"
              type="button"
              :disabled="currentPage >= totalPages"
              @click="currentPage++"
            >
              Siguiente
            </button>
          </li>
        </ul>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import * as XLSX from 'xlsx'
import jsPDF from 'jspdf'
import autoTable from 'jspdf-autotable'

const props = defineProps({
  items: {
    type: Array,
    default: () => []
  },
  columns: {
    type: Array,
    default: () => []
  },
  title: {
    type: String,
    default: 'Reporte'
  }
})

const searchQuery = ref('')
const sortKey = ref('')
const sortOrders = ref({})
const currentPage = ref(1)
const pageSize = ref(10)

watch(
  () => props.columns,
  (columns) => {
    columns.forEach((col) => {
      if (sortOrders.value[col.key] === undefined) {
        sortOrders.value[col.key] = 1
      }
    })
  },
  { immediate: true, deep: true }
)

function sortBy(key) {
  sortKey.value = key
  sortOrders.value[key] = (sortOrders.value[key] || 1) * -1
}

const filteredData = computed(() => {
  let result = [...props.items]

  if (searchQuery.value.trim()) {
    const query = searchQuery.value.toLowerCase().trim()

    result = result.filter((item) =>
      props.columns.some((col) => {
        const value = item[col.key]

        return value !== null &&
          value !== undefined &&
          String(value).toLowerCase().includes(query)
      })
    )
  }

  if (sortKey.value) {
    const order = sortOrders.value[sortKey.value] || 1

    result.sort((a, b) => {
      const valueA = a[sortKey.value] ?? ''
      const valueB = b[sortKey.value] ?? ''

      if (valueA === valueB) return 0

      return valueA > valueB ? order : -order
    })
  }

  return result
})

const totalPages = computed(() =>
  Math.ceil(filteredData.value.length / pageSize.value) || 1
)

const startIndex = computed(() =>
  (currentPage.value - 1) * pageSize.value
)

const endIndex = computed(() =>
  startIndex.value + pageSize.value
)

const paginatedData = computed(() =>
  filteredData.value.slice(startIndex.value, endIndex.value)
)

watch(
  [searchQuery, pageSize, () => props.items],
  () => {
    currentPage.value = 1
  },
  { deep: true }
)

watch(totalPages, (total) => {
  if (currentPage.value > total) {
    currentPage.value = total
  }
})

function getFileName() {
  return props.title
    .toLowerCase()
    .replace(/[^a-z0-9áéíóúñ]+/gi, '_')
}

function exportToExcel() {
  if (filteredData.value.length === 0) return

  const exportData = filteredData.value.map((row) => {
    const obj = {}

    props.columns.forEach((col) => {
      obj[col.label] = row[col.key] ?? ''
    })

    return obj
  })

  const worksheet = XLSX.utils.json_to_sheet(exportData)
  const workbook = XLSX.utils.book_new()

  XLSX.utils.book_append_sheet(workbook, worksheet, 'Datos')

  XLSX.writeFile(
    workbook,
    `${getFileName()}_${Date.now()}.xlsx`
  )
}

function exportToPDF() {
  if (filteredData.value.length === 0) return

  const doc = new jsPDF()

  doc.text(props.title, 14, 15)

  const headers = props.columns.map((col) => col.label)

  const rows = filteredData.value.map((row) =>
    props.columns.map((col) => {
      const value = row[col.key]
      return value !== null && value !== undefined
        ? String(value)
        : ''
    })
  )

  autoTable(doc, {
    head: [headers],
    body: rows,
    startY: 20,
    theme: 'striped'
  })

  doc.save(`${getFileName()}_${Date.now()}.pdf`)
}
</script>

<style scoped>
.datagrid-container {
  background-color: #fff;
  padding: 1.25rem;
  border-radius: 0.5rem;
  box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.search-box {
  min-width: 220px;
  max-width: 350px;
  flex: 1;
}
</style>
