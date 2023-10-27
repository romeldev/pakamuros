<template>
    <SearchPacienteMenu @selected="handlePaciente($event)" ref="pacienteMenu">
        <template v-slot:activator>
            <v-text-field label="# HC" v-model="form.hc" hide-details dense outlined clearable
                append-icon="mdi-account-search-outline" clear-icon="mdi-close-circle"
                @click:append="$refs.pacienteMenu.openEvent()" @click:clear="clearPaciente"
                @keydown.enter="getData()">
            </v-text-field>
        </template>
    </SearchPacienteMenu>
</template>

<script>
export default {

}
</script>

<style>

</style>
