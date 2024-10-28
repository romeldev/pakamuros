<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            FARMACIAS
        </v-card-subtitle>
        <v-divider class="my-0"></v-divider>
        <v-card-text class="pa-0">

            <v-autocomplete dense outlined
                class="pa-3"
                :items="farmacias"
                placeholder="Buscar Farmacia"
                hide-details="auto"
                return-object
                @change="addItem"
                ref="buscadorFarmacia"
            ></v-autocomplete>

            <v-data-table dense class="data-table"
                :headers="headers"
                :items="form.Farmacias"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
                fixed-header
                height="130px"
            >
                <template v-slot:[`item.actions`]="{ index }" >
                    <v-btn icon small @click="removeItem(index)">
                        <v-icon>mdi-delete-empty-outline</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
            
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        farmacias: { type: Array, default: () => [] },
        form: { type: Object, requied: true }
    },

    data() {
        return {
            headers: [
                //{ text: 'Código', value: 'Codigo', width: 80 },
                { text: 'Farmacia', value: 'Descripcion' },
                { text: '', value: 'actions', width: 80, align: 'center' },
            ],
        }
    },


    computed: {
        _farmacias() {
            return this.serviciosSis.map(item => {
                return {
                    ...item,
                    value: item.IdFarmacia,
                    text: `${item.Descripcion}`
                }
            })
        }
    },

    methods: {
        addItem(e) {
            const farmacia = this.form.Farmacias.find(item => item.IdFarmacia === e.value);
            if(farmacia) {
                this.$toast('warning', `La Farmacia ${farmacia.Descripcion} ya se encuentra agregado.`)
                this.$refs.buscadorFarmacia.reset();
                return
            }
            
            this.form.Farmacias.push({
                IdFarmacia: e.value,
                Descripcion: e.text,
            });            

            this.$refs.buscadorFarmacia.reset();
        },
        
        removeItem(index) {
            this.form.Farmacias.splice(index, 1);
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