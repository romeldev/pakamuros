<template>
    <v-menu bottom offset-y>
        <template v-slot:activator="{ on, attrs }">
            <v-btn icon small v-bind="attrs" v-on="on">
                <v-icon small>mdi-cog</v-icon>
            </v-btn>
        </template>
        <v-list dense>
            <v-list-item v-if="!hiddeWatch" @click="$emit('click', 'show')" color="success">
                <v-list-item-title>
                                    <v-icon small left>mdi-eye</v-icon>
                                    Ver
                                </v-list-item-title>
            </v-list-item>
            <v-list-item v-if="!hiddeEdit" @click="$emit('click', 'edit')" color="success">
                <v-list-item-title class="success--text">
                                    <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                    Editar
                                </v-list-item-title>
            </v-list-item>
            <v-list-item v-if="!hiddeDelete" @click="$emit('click', 'delete')" color="red">
                <v-list-item-title class="error--text">
                                    <v-icon small class="error--text" left>mdi-delete</v-icon>
                                    Eliminar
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
        hiddeWatchComp(){
            if(this.permissions){
                return !this.$can(this.permissions, "Consultar") && this.hiddeWatch;
            }
            return this.hiddeWatch;
        },
        hiddeEditComp(){
            if(this.permissions){
                return !this.$can(this.permissions, "Modificar") && this.hiddeEdit;
            }
            return this.hiddeEdit;
        },
        hiddeDeleteComp(){
            if(this.permissions){
                return !this.$can(this.permissions, "Eliminar") && this.hiddeDelete;
            }
            return this.hiddeDelete;
        },
    },
}
</script>

<style></style>
