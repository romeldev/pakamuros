<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            CODIGO PRESTACIONAL - SIS
        </v-card-subtitle>
        <v-divider class="my-0"></v-divider>
        <v-card-text class="pa-0">

            <v-autocomplete dense outlined
                class="pa-3"
                :items="_serviciosSis"
                label="Buscar código"
                hide-details="auto"
                return-object
                @change="addItem"
                ref="buscadorCodigo"
                :clearable="clearable"
                :disabled="disabled"
            ></v-autocomplete>

            <v-data-table dense class="data-table"
                :headers="headers"
                :items="form.ServiciosSis"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
                height="130px"
            >
                <template v-slot:[`item.actions`]="{ index }" >
                    <v-btn icon x-small @click="removeItem(index)" :disabled="disabled">
                        <v-icon color="error">mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        serviciosSis: {
            type: Array,
            default: () => []
        },
        form: {
            type: Object,
            requied: true
        },
        disabled: {
            type: Boolean,
            default: false
        }, // Prop para manejar el estado
        clearable: {
            type: Boolean,
            default: false
        }, // Prop para manejar el estado
    },

    data() {
        return {
            headers: [
                { text: 'Código', value: 'Codigo', width: 50, align: 'center' },
                { text: 'Servicio SIS', value: 'Descripcion' },
                { text: 'Acciones', value: 'actions', width: 50, align: 'center' },
            ],
        }
    },

    computed: {
        _serviciosSis() {
            return this.serviciosSis.map(item => {
                return {
                    ...item,
                    value: item.IdServicio,
                    text: `${item.IdServicio} - ${item.Descripcion}`
                }
            })
        }
    },

    methods: {
        addItem(e) {
            const found = this.form.ServiciosSis.find(item => item.Codigo === e.IdServicio);
            if(found) {
                this.$toast('warning', `El código ${e.IdServicio} ya se encuentra agregado.`)
                return
            }

            this.form.ServiciosSis.push({
                Codigo: e.IdServicio,
                Descripcion: e.Descripcion,
            });

            this.$refs.buscadorCodigo.reset();
        },

        removeItem(index) {
            this.form.ServiciosSis.splice(index, 1);
            this.$refs.buscadorCodigo.reset();
        }
    },
}
</script>

<style scoped>
    .data-table >>> thead th {
        background: #124A71 !important;
    }
</style>
