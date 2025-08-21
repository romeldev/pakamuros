<template>
    <v-menu bottom offset-y>
        <template v-slot:activator="{ on, attrs }">
            <v-btn v-bind="attrs" v-on="on" icon small>
                <v-icon small>mdi-cog</v-icon>
            </v-btn>
        </template>
        <v-list dense>
            <v-list-item v-if="!hiddeWatch" @click="$emit('click', 'show')" color="success">
                <v-icon small left>mdi-eye</v-icon>
                <v-list-item-title>Ver</v-list-item-title>
            </v-list-item>
            <v-list-item v-if="!hiddeEdit" @click="$emit('click', 'edit')" color="primary">
                <v-icon class="success--text" small left>mdi-pencil</v-icon>
                <v-list-item-title class="success--text">Editar</v-list-item-title>
            </v-list-item>
            <v-list-item v-if="!hiddeDelete" @click="$emit('click', 'delete')" color="red">
                <v-icon class="error--text" small left>mdi-delete</v-icon>
                <v-list-item-title class="error--text">Eliminar</v-list-item-title>
            </v-list-item>
        </v-list>
    </v-menu>
</template>

<script>
export default {
    props: {
        hiddeWatch: {
            type: Boolean,
            default: false,
        },
        hiddeEdit: {
            type: Boolean,
            default: false,
        },
        hiddeDelete: {
            type: Boolean,
            default: false,
        },
        permissions: {
            type: String,
        },
    },
    computed: {
        hiddeWatchComp() {
            if (this.permissions) {
                return !this.$can(this.permissions, "Consultar") && this.hiddeWatch;
            }
            return this.hiddeWatch;
        },
        hiddeEditComp() {
            if (this.permissions) {
                return !this.$can(this.permissions, "Modificar") && this.hiddeEdit;
            }
            return this.hiddeEdit;
        },
        hiddeDeleteComp() {
            if (this.permissions) {
                return !this.$can(this.permissions, "Eliminar") && this.hiddeDelete;
            }
            return this.hiddeDelete;
        },
    },
}
</script>

<style></style>
