<template>
  <v-card>
    <v-text-field
      v-model="searchQuery"
      label="Search"
      solo-inverted
      @input="handleInput"
      @keydown.down="selectNext"
      @keydown.up="selectPrevious"
      @keydown.enter="handleEnter"
      ref="searchInput"
    />
    <v-menu
      v-model="isMenuOpen"
      :close-on-content-click="false"
      :nudge-right="40"
      transition="scale-transition"
      offset-y
    >
      <template v-slot:activator="{ on }"></template>
      <v-card>
        <v-list dense>
          <v-list-item
            v-for="(item, index) in searchResults"
            :key="index"
            @click="selectItem(item)"
            @mouseenter="setActiveIndex(index)"
            @mouseleave="setActiveIndex(-1)"
            :class="{'active': index === activeIndex}"
          >
            <v-list-item-title>{{ item }}</v-list-item-title>
          </v-list-item>
          <v-list-item v-if="!searchResults.length">
            <v-list-item-title>No results found.</v-list-item-title>
          </v-list-item>
        </v-list>
      </v-card>
    </v-menu>
  </v-card>
</template>

<script>
export default {
  data() {
    return {
      searchQuery: '',
      searchResults: [],
      isMenuOpen: false,
      activeIndex: -1
    }
  },
  methods: {
    handleInput() {
      // Llamar a una API o a una función de búsqueda
      // para obtener los resultados de búsqueda y actualizar
      // la lista de resultados
      this.searchResults = ['Result 1', 'Result 2', 'Result 3']
      this.activeIndex = -1
      this.isMenuOpen = true
    },
    selectItem(item) {
      this.searchQuery = item
      this.isMenuOpen = false
      // Llamar a una función para realizar la búsqueda 
      // con el término seleccionado
    },
    handleEnter() {
      if (this.activeIndex !== -1) {
        this.selectItem(this.searchResults[this.activeIndex])
      } else {
        // Llamar a una función para realizar la búsqueda 
        // con el término ingresado
      }
    },
    setActiveIndex(index) {
      this.activeIndex = index
    },
    selectNext() {
      if (this.activeIndex < this.searchResults.length - 1) {
        this.activeIndex++
      }
    },
    selectPrevious() {
      if (this.activeIndex > 0) {
        this.activeIndex--
      }
    }
  }
}
</script>

<style scoped>
.active {
  background-color: rgba(0, 0, 0, 0.1);
}
</style>
