<template>
    <v-card>
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <!-- <v-btn icon class="ml-3" color="primary" @click="clearFiltro()">
                <v-icon >mdi-magnify</v-icon>
            </v-btn> -->
            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <!-- BuscarTexto / BuscarPor -->
                <v-col cols="10" sm="10" md="6">
                    <v-text-field dense outlined clearable
                        type="search"
                        label="Buscar"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @search="getData()"
                        class="input-prepend"
                    >
                        <template #prepend>
                            <div style="width: 150px;">
                                <v-select dense outlined
                                    :items="filtros"
                                    label="Filtro"
                                    v-model="form.BuscarPor"
                                    hide-details="auto"
                                    :error="form.errors.has('BuscarPor')"
                                    :error-messages="form.errors.get('BuscarPor')"
                                    @search="getData()"
                                ></v-select>
                            </div>
                        </template>
                    </v-text-field>
                </v-col>
                <v-col cols="2" sm="2" md="2">
                    <v-btn fab small class="primary right" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" sm="12" md="12" class="mb-2">
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        :loading="loading"
                        disable-sort
                        disable-filtering
                        disable-pagination
                        hide-default-footer
                        class="mt-2 elevation-2 rounded"
                    >

                        <template v-slot:[`item.TipoProducto`]="{ item }" >
                            <v-switch dense class="mt-0"
                                v-model="item.TipoProducto"
                                inset small
                                true-value="1"
                                false-value="0"
                                hide-details="auto"
                                @change="onSubmit(item)"
                                :loading="loadingItem==item.IdProducto"
                                :disabled="loadingItem==item.IdProducto"
                            ></v-switch>
                        </template>
                    </v-data-table>
                </v-col>
                <v-col cols="12" sm="2" md="2">
                    <v-select dense outlined
                        v-model="itemsPerPage"
                        :items="[10, 25, 50, 100]"
                        label="Ítems por página"
                        hide-details="auto"
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="10" md="10">
                    <v-pagination
                        v-model="form.page"
                        :length="pageCount"
                        total-visible="7"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>
        </v-card-text>
        <!-- <v-card-actions>
            <div style="width: 120px;">
                <v-select dense outlined
                    v-model="itemsPerPage"
                    :items="[10, 25, 50, 100]"
                    label="Item por pagina"
                    hide-details="auto"
                    @change="getData()"
                ></v-select>
            </div>
            <v-pagination class="mx-auto"
                v-model="form.page"
                :length="pageCount"
                total-visible="7"
                @input="getData(false)"
            ></v-pagination>
        </v-card-actions> -->
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-pill',
            title: 'Catálogo Medicamentos e Insumos',
            loading: false,
            pageCount: 0,
            itemsPerPage: 10,

            form: new Form({
                BuscarPor: 'Codigo',
                BuscarTexto: null,
                page: 1,
            }),

            filtros: [
                { text: 'Código', value: 'Codigo' },
                { text: 'Nombre', value: 'Nombre' },
            ],

            headers: [
                { text: 'ID', value: 'IdProducto', width: 100, align: 'center'  },
                { text: 'Código', value: 'Codigo', width: 100, align: 'center'  },
                { text: 'Nombre', value: 'Nombre' },
                // { text: 'Denominacion', value: 'Denominacion' },
                // { text: 'Concentracion', value: 'Concentracion' },
                // { text: 'Presentacion', value: 'Presentacion' },
                // { text: 'FormaFarmaceutica', value: 'FormaFarmaceutica' },
                { text: 'Insumo', value: 'TipoProducto', width: 100, align: 'center' },
            ],

            items: [],
            totalItems: 0,
            loadingItem: -1,
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        async getData(resetPage=true) {
            if(resetPage) this.form.page = 1
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                }
                const {data} = await this.form.get('/soporte/catalogo/bienes-insumos', {params})
                this.items = data.data
                this.pageCount = data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async onSubmit(item) {
            try {
                this.loadingItem = item.IdProducto
                const {data} = await axios.put(`/soporte/catalogo/bienes-insumos/${item.IdProducto}/tipo-producto`, item)
                this.$toast('success', 'Tipo de producto actualizado')

            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al actualizar tipo de producto')
                item.TipoProducto = item.TipoProducto=='1' ? '0' : '1'
            } finally {
                this.loadingItem = -1
            }
        },
    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>

