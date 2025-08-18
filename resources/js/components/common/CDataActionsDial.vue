<template>
    <v-menu offset-y>
        <template v-slot:activator="{ on, attrs }">
            <v-btn 
                icon 
                small
                v-bind="attrs"
                v-on="on"
                :disabled="disabled"
                :loading="loading"
                title="Acciones"
            >
                <v-icon small>mdi-cog</v-icon>
            </v-btn>
        </template>

        <v-list dense>
            <!-- Slot para opciones personalizadas al principio -->
            <slot name="body.prepend"></slot>

            <!-- Opción de Ver -->
            <slot name="opt.watch">
                <v-list-item 
                    v-if="!(hiddeWatch || !can('C'))"
                    @click="$emit('click', 'read')"
                >
                    <v-icon small left>mdi-eye</v-icon>
                    <v-list-item-title>Ver</v-list-item-title>
                </v-list-item>
            </slot>

            <!-- Opción de Editar -->
            <v-list-item 
                v-if="!(hiddeEdit || !can('M'))"
                @click="$emit('click', 'edit')"
            >
                <v-icon small left class="success--text">mdi-pencil</v-icon>
                <v-list-item-title class="success--text">Editar</v-list-item-title>
            </v-list-item>
            <!-- Slot para opciones personalizadas al final -->
            <slot name="body.append"></slot>
            <!-- Opción de Eliminar -->
            <slot name="opt.delete">
                <v-list-item 
                    v-if="!(hiddeDelete || !can('E'))"
                    @click="$emit('click', 'delete')"
                >
                    <v-icon small left class="error--text">mdi-delete</v-icon>
                    <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                </v-list-item>
            </slot>
        </v-list>
    </v-menu>
</template>

<script>
export default {
    props: {
        hiddeWatch: { type: Boolean, default: false, },
        hiddeEdit: { type: Boolean, default: false, },
        hiddeDelete: { type: Boolean, default: false, },
        permissions: { type: String, },
        direction: { type: String, default: "left", },
        disabled: { type: Boolean, default: false, },
        transition: { type: String, default: "slide-x-transition", },
        loading: { type: Boolean, default: false, },
    },
    data: () => ({
        fab: false,
    }),
    methods: {
        can(action) {
            return this.permissions ? this.$can(this.permissions, action) : true;
        }
    },
}
</script>
<style scoped>
.fix-dial {
    display: inline !important;
    width: 24px !important;
    height: 24px !important;
}
</style>
