<template>
    <v-card class="pb-2">
        <v-row
            v-for="(outerItem, outerIndex) in [1, 2, 3]"
            :key="outerIndex"
            >
            <v-col cols="2" class="d-flex align-center justify-center pr-0">
                <div class="text-center">
                <div class="font-weight-bold">12/08/2025</div>
                </div>
            </v-col>

            <v-col cols="10">
                <v-list dense>
                <v-list-item
                    v-for="(item, index) in items"
                    :key="index"
                >
                    <v-list-item-content class="p-0">
                    <v-list-item-title>
                        {{ item.titulo }}
                        <v-chip
                        class="ma-2"
                        x-small
                        color="teal"
                        text-color="white"
                        >
                        Definitivo
                        </v-chip>
                    </v-list-item-title>
                    <v-list-item-subtitle>
                        Consultorio: {{ item.detalle }}
                    </v-list-item-subtitle>
                    </v-list-item-content>
                </v-list-item>
                </v-list>
            </v-col>

            <v-col cols="12" class="p-0">
                <v-divider class="m-0"></v-divider>
            </v-col>
        </v-row>
        <br>
        <div class="text-center">
            <v-pagination
            :length="15"
            :total-visible="7"
            ></v-pagination>
        </div>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            /*items: [
                //{ header: 'Today' },
                {
                fecha: '12/08/2025',
                title: 'A01.1 Fiebre paratifoidea A',
                },
                { divider: true, inset: true },
                {
                fecha: '10/08/2025',
                title: 'A01.4 Fiebre paratifoidea, no especificada',
                },
                { divider: true, inset: true },
                {
                fecha: '08/08/2025',
                title: 'Oui oui',
                },
                { divider: true, inset: true },
                
            ],*/
            fechaDia: '12',
            fechaMes: 'Ago',
            items: [
                { titulo: 'A01.4 Fiebre paratifoidea, no especificada', detalle: 'CE NEUROLOGIA 1' },
                { titulo: 'A00.1 Colera debido a Vibrio cholerae O1, biotipo cholerae', detalle: 'HOSP SOP 02 CIRUGÍA MAYOR ELECTIVA' },
                { titulo: 'A02.8 Otras infecciones especificadas como debidas a Salmonella', detalle: 'CE GINECOLOGICO 1' }
            ]

        }
    },

    watch: {
        search(value) {
            if( value &&  value.length > 3) {
                this.buscar()
            }
        }
    },

    methods: {

        handleChange(action) {
            this.$emit('change', {action, ubigeo: this.ubigeo})
            this.$refs.autocomplete2.reset()
        },

        async buscar() {
            if( this.loading ) return

            try {
                this.loading = true
                const params = { search: this.search }
                const {data} = await axios.get('/buscar/ubigeo', {params})
                this.items = data.data
            } catch (error) {
                console.log('my-error', error.message)
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style>

</style>
