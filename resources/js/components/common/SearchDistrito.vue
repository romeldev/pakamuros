<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="900"
    >
        <v-card>
            <v-card-title>
                <v-icon v-if="icon" left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn @click="close()" icon>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
                <v-row class="pt-3">
                    <v-col cols="12">
                        <v-row>
                            <!-- IdDepartamento -->
                            <v-col cols="12" sm="4">
                                <v-autocomplete dense outlined
                                    :items="meta.departamentos"
                                    label="Departamento"
                                    v-model="form.IdDepartamento"
                                    hide-details="auto"
                                    :error="form.errors.has('IdDepartamento')"
                                    :error-message="form.errors.get('IdDepartamento')"
                                    @change="() => {
                                        form.IdProvincia = null
                                    }"
                                ></v-autocomplete>
                            </v-col>

                            <!-- IdProvincia -->
                            <v-col cols="12" sm="4">
                                <v-autocomplete dense outlined
                                    :items="_provincias"
                                    label="Provincia"
                                    v-model="form.IdProvincia"
                                    hide-details="auto"
                                    :error="form.errors.has('IdProvincia')"
                                    :error-message="form.errors.get('IdProvincia')"
                                ></v-autocomplete>
                            </v-col>

                            <!-- Distrito -->
                            <v-col cols="12" sm="4">
                                <v-text-field dense outlined
                                    label="Distrito"
                                    v-model="form.Distrito"
                                    hide-details="auto"
                                    :error="form.errors.has('Distrito')"
                                    :error-message="form.errors.get('Distrito')"
                                    @keyup.enter="getData()"
                                >
                                    <template #append-outer>
                                        <v-icon @click="getData()"  tabindex="-1">mdi-magnify</v-icon>
                                    </template>
                                </v-text-field>
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>
            </v-card-title>
            <v-card-text>
                <pre>{{  form.data()  }}</pre>
                <v-data-table dense
                    :headers="headers"
                    :items="items"
                    :loading="loading"
                    disable-filtering
                    disable-sort
                    disable-pagination
                    hide-default-footer
                >
                    <template v-slot:[`item.esActivo`]="{ item }" >
                        <v-icon color="success" small
                            v-if="item.esActivo=='1'"
                        >mdi-check</v-icon>
                    </template>

                    <template v-slot:[`item.select`]="{ item }" >
                        <v-btn icon @click="onSelect(item)" title="Seleccionar">
                            <v-icon>mdi-cursor-pointer</v-icon>
                        </v-btn>
                    </template>

                </v-data-table>
            </v-card-text>
            <v-card-actions>
                <v-pagination class="mx-auto"
                    v-model="page"
                    :length="pageCount"
                    total-visible="7"
                    @input="getData(false)"
                ></v-pagination>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {

    props: {
        closeAffterSelect: {
            type: Boolean,
            default: true,
        },
    },

    data() {
        return {
            icon: 'mdi-magnify',
            title: 'BUSCAR DISTRITO',
            loading: false,
            dialog: false,
            form: new Form({
                IdDepartamento: null,
                IdProvincia: null,
                Distrito: null,
            }),

            headers: [
                { text: '', value: 'select', align: 'center', width: 60 },
                { text: 'CÓDIGO', value: 'IdDistrito', width: 120 },
                { text: 'DISTRITO', value: 'Nombre' },
                { text: 'PROVINCIA', value: 'Provincia' },
                { text: 'DEPARTAMENTO', value: 'Departamento' },
            ],

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,


            meta: {
                departamentos: [],
                provincias: [],
            },

            loadingMeta: false,
            loadedMeta: false,
        }
    },

    computed: {
        _provincias() {
            return this.meta.provincias.filter(item => item.IdDepartamento==this.form.IdDepartamento)
        }
    },  

    methods: {

        onSelect(item) {
            this.$emit('select', item)
            if(this.closeAffterSelect) this.close()
        },

        async open(){
            this.dialog = true

            if(!this.loadedMeta)  this.getMeta()
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.items = [],
            this.itemsPerPage = 10,
            this.pageCount = 0,
            this.page = 1,
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaSearchDistrito'
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                this.items = []
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
                const {data} = await this.form.get('/common/search/distritos', {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style>

</style>