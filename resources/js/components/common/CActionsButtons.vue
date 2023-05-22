<template>
  <div class="d-flex flex-wrap">
    <div>
      <v-chip label outlined>
        <v-icon left> mdi-label </v-icon>
        <slot name="title"></slot>
      </v-chip>
    </div>
    <div class="pl-2">
      <v-btn
        small
        color="primary"
        class="mr-2"
        @click="$emit('clicked', 'create')"
      >
        <v-icon left> mdi-file-outline </v-icon>
        AGREGAR
      </v-btn>
    </div>
    <div class="pl-2">
      <v-btn
        small
        color="primary"
        class="mr-2"
        @click="$emit('clicked', 'edit')"
      >
        <v-icon left> mdi-lead-pencil </v-icon>
        MODIFICAR
      </v-btn>
    </div>
    <div class="pl-2">
      <v-btn
        small
        color="primary"
        class="mr-2"
        @click="$emit('clicked', 'watch')"
        ><v-icon left> mdi-magnify </v-icon>
        CONSULTAR
      </v-btn>
    </div>
  </div>
</template>

<script>
export default {};
</script>

<style>
</style>
