<template>
    <v-menu bottom offset-y>
        <template v-slot:activator="{ on, attrs }">
            <v-btn class="ma-0" v-bind="attrs" v-on="on" color="primary" x-small>
                ACCIONES
                <v-icon right>
                    mdi-arrow-down-drop-circle-outline
                </v-icon></v-btn>
        </template>
        <v-list dense>
            <v-list-item v-if="!hiddeWatch" @click="$emit('click', 'show')" color="success">
                <v-list-item-title class="success--text">
                    <v-icon left x-small color="success"> mdi-eye </v-icon>
                    VER
                </v-list-item-title>
            </v-list-item>
            <v-list-item v-if="!hiddeEdit" @click="$emit('click', 'edit')" color="primary">
                <v-list-item-title class="primary--text">
                    <v-icon left x-small color="primary"> mdi-pencil </v-icon>
                    EDITAR
                </v-list-item-title>
            </v-list-item>
            <v-list-item v-if="!hiddeDelete" @click="$emit('click', 'delete')" color="red">
                <v-list-item-title class="red--text">
                    <v-icon left x-small color="red">mdi-trash-can-outline</v-icon>
                    ELIMINAR
                </v-list-item-title>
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
