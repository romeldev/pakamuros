<template>
  <div class="row">
    <div class="col-md-2 col-lg-2">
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
    <div class="col-md-2 col-lg-2">
      <v-btn
        small
        color="primary"
        class="mr-2"
        @click="$emit('clicked', 'edit')"
      >
        <v-icon left> mdi-lead-pencil </v-icon>MODIFICAR
      </v-btn>
    </div>
    <div class="col-md-2 col-lg-2">
      <v-btn
        small
        color="primary"
        class="mr-2"
        @click="$emit('clicked', 'watch')"
        ><v-icon left> mdi-magnify </v-icon>CONSULTAR</v-btn
      >
    </div>
  </div>
</template>

<script>
export default {};
</script>

<style>
</style>
