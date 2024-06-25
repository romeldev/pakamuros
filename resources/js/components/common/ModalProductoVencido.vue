<template>
    <v-dialog v-model="dialog" persistent scrollable width="100%">
        <v-card>
            <v-card-title>
                <v-btn elevation="0" x-small @click="closeForm()" color="error" title="Cerrar" fab right top absolute
                    class="btn-close">
                    <v-icon color="white">mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <List ref="listRef" />
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import List from "@moduleFarm/components/reports/ProductosVencidosList.vue"
export default {
    components: {
        List,
    },

    computed:{
        dialog: {
            get() {
                return this.$store.state.farmacia.maestras.ShowProductoVencido;
            },
            set(value) {
                this.$store.commit("farmacia/maestras/SET_SHOW_PRODUCTO_VENCIDO", value);
            }
        }
    },

    methods: {
        closeForm() {
            this.dialog = false;
            this.$emit("close");
        },
    }
}
</script>

<style lang="css" scoped>

.btn-close {
    /* position: fixed; */
    z-index: 10000;
    top: 0px!important;
    right: 1.5rem!important;
}
</style>

