<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="700"
    >
        <v-card>
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                <v-icon >mdi-close</v-icon>
            </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pt-3">

                <v-row dense>
                    <v-col cols="12" sm="4" md="4">
                        <v-text-field dense outlined
                            label="Código" clearable
                            v-model="filtro.Codigo"
                            hide-details="auto"
                            @keyup.enter="getData()"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="10" sm="6" md="6">
                        <v-text-field dense outlined
                            label="Descripción" clearable
                            v-model="filtro.Descripcion"
                            hide-details="auto"
                            @keyup.enter="getData()"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="2" md="2" sm="2" class="text-left">
                        <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                    </v-col>
                    <v-col cols="12" sm="12" md="12">
                        <v-data-table dense
                            :headers="headers"
                            :items="items"
                            :loading="loading"
                            :search.sync="search"
                            hide-default-footer
                            disable-sort
                            class="elevation-2 rounded"
                        >
                            <template v-slot:[`item.select`]="{ item }" >
                                <v-btn icon @click="selectItem(item)" title="Seleccionar"
                                    :loading="loadingCiex.includes(item.CodigoSinPto)"
                                >
                                    <v-icon>mdi-cursor-pointer</v-icon>
                                </v-btn>
                            </template>
                        </v-data-table>
                    </v-col>
                    <v-col cols="12" sm="12" md="12">
                        <v-pagination
                            v-model="page"
                            :length="pageCount"
                            total-visible="7"
                            @input="getData(false)"
                        ></v-pagination>
                    </v-col>
                </v-row>

            </v-card-text>
            <!-- <v-card-actions>
                <v-pagination class="mx-auto"
                    v-model="page"
                    :length="pageCount"
                    total-visible="7"
                    @input="getData(false)"
                ></v-pagination>
            </v-card-actions> -->
        </v-card>
    </v-dialog>
</template>

<script>
export default {

    props: {
        closeAfterSelect: {
            type: Boolean,
            default: true,
        },
    },

    data() {
        return {
            icon: 'mdi-magnify',
            title: 'DIAGNÓSTICOS',
            loading: false,
            dialog: false,

            headers: [
                { text: '', value: 'select', width: 40, align: 'center' },
                { text: 'Código', value: 'CodigoSinPto', width: 100, align: 'center' },
                { text: 'Descripción', value: 'Descripcion' },
            ],

            filtro: new Form({
                Codigo: null,
                Descripcion: null,
            }),

            search: null,

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            loadingCiex: [],
        }
    },

    methods: {

        async selectItem(item) {
            // const itemRefcon = await this.getDiagnosticoRefcon(item.CodigoSinPto)
            // if(itemRefcon){
            //     this.$emit('click:select', {item, itemRefcon})
            //     if(this.closeAfterSelect) this.close()
            // }
            this.$emit('click:select', {item, itemRefcon: null})
            if(this.closeAfterSelect) this.close()
        },

        open(IdEstab=null){
            this.IdEstab = IdEstab
            this.dialog = true

            this.getData()
        },

        close() {
            this.IdEstab = null
            this.items = []
            this.dialog = false
            this.loadingCiex = []
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                this.items = []
                const params = {
                    ...this.filtro.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
                const { data } = await axios.get(`/refcon/buscar-diagnosticos`, { params })
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async getDiagnosticoRefcon(ciex)
        {
            try {
                this.loadingCiex.push(ciex)
                const { data } = await axios.get(`/refcon/buscar-diagnosticos/${ciex}/refcon`)
                if(data.success){
                    return data.data[0]
                }else {
                    return null
                }
            } catch (error) {
                this.$toast('error', `Error al obtener el diagnostico ${ciex}`)
            } finally {
                this.loadingCiex = this.loadingCiex.filter(item => item!=ciex)
            }
        }
    }
}
</script>

<style>

</style>
