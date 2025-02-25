<template>
    <div>
        <v-btn x-small color="primary"
                rounded
                @click="clickCrud('create', null, null, IdTipoRecetaAtencion)"
                v-if="!readMode && !byTypeReceta"
            >
            <v-icon left>mdi-plus</v-icon>
            Nuevo
        </v-btn>
        <v-menu offset-y v-if="!readMode && byTypeReceta">
            <template v-slot:activator="{ attrs, on }">
                <v-btn x-small color="primary"
                    v-bind="attrs"
                    v-on="on"
                    rounded
                >
                    <v-icon left>mdi-plus</v-icon>
                    Nuevo
                </v-btn>
            </template>

            <v-list dense>
                <v-list-item
                    v-for="tipo in tiposReceta"
                    :key="tipo.value"
                    link
                    @click="clickCrud('create', null, null, tipo.value)"
                >
                    <v-list-item-title>{{ tipo.text }}</v-list-item-title>
                </v-list-item>
            </v-list>
        </v-menu>
    </div>
</template>

<script>

export default {
    props: {
        byTypeReceta: { type: Boolean, default: false },
        tiposReceta: { type: Array, default: () => [] },
        readMode: { type: Boolean, default: false },
        IdTipoRecetaAtencion: { type: Number},
    },

    components: {

    },

    data() {
        return {
        }
    },

    methods: {

        clickCrud(action='create', item=null, index=null, idTipoRecetaAtencion=null) {   
            this.$emit('click:crud', { action, item, index, idTipoRecetaAtencion })
        }

    }
}
</script>
