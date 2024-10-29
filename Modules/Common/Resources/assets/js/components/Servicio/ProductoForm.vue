<template>
     <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card>
            <v-card-title>
            <v-icon left v-if="icon">{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn dark fab x-small color="error" @click="close()">
                <v-icon >mdi-close</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="10" sm="10" md="10">
                        <v-text-field dense outlined type="text" :label="'Nombre'" v-model="form.Descripcion"
                            hide-details="auto" :error="form.errors.has('Descripcion')" clearable
                            :error-messages="form.errors.get('Descripcion')"
                            @change="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="2" sm="2" md="2" class="text-left">
                        <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                    </v-col>
                    <v-col cols="12">
                        <v-data-table dense :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                            hide-default-footer :items-per-page="itemsPerPage" class="mt-n2 elevation-2 rounded">
                            <template v-slot:[`item.actions`]="{ item }">
                                <v-btn icon small @click="clickCrud(item)">
                                    <v-icon samll>mdi-cursor-pointer</v-icon>
                                </v-btn>
                            </template>

                        </v-data-table>
                    </v-col>
                    <v-col cols="12" sm="2" md="2">
                        <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Ítems por página"
                            hide-details="auto" @change="getData()">
                        </v-select>
                    </v-col>
                    <v-col cols="12" sm="10" md="10">
                        <v-pagination v-model="page" :length="pageCount" total-visible="7"
                            @input="getData(false)">
                        </v-pagination>
                    </v-col>
                </v-row>
            </v-card-text>
            <!-- <v-card-actions>
                <div style="width: 150px">
                <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Items por página"
                    hide-details="auto" @change="getData()"></v-select>
                </div>
                <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="10"
                    @input="getData(false)"></v-pagination>
            </v-card-actions> -->
        </v-card>



    </v-dialog>
</template>

<script>

export default {

    data() {
        return {
            icon: "mdi-medical-bag",
            title: "Buscador - Productos",
            dialog: false,
            loading: false,
            loadingForm: false,
            form: new Form({
                IdProducto: null,
                Descripcion: null,
                Codigo: null,
            }),
            action: null,
            tipoProducto: null,

            headers: [
                { text: "Seleccionar", value: "actions", width: 100, align: "center" },
                { text: "Código", value: "Codigo", align: "center" },
                { text: "Nombre", value: "Nombre" },
            ],

            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
            pageOptions: [10, 25, 50, 100],
            filtros: [
                { text: "Código", value: "Codigo" },
                { text: "Nombre", value: "Nombre" },
            ],

            loadedMeta: false,

        };
    },

    // mounted() {
    //     this.getData();
    // },

    methods: {
        async clickCrud(item = null) {
            this.$emit('click:select', this.tipoProducto , item );
            this.closeForm();
        },

        async open(tipoProducto) {
            this.tipoProducto = tipoProducto
            this.dialog = true
            if(!this.loadedMeta) await this.getData()
        },

        close() {
            this.form.clear();
            this.form.reset();
            this.action = null;
            this.item = null;
            this.dialog = false;

        },

        closeForm() {
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false

        },

        async getData(resetPage = true) {
            if (resetPage) this.page = 1;
            try {
                this.loading = true;
                const params = {
                    ...this.form.data(),
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                };
                const { data } = await this.form.get("/common/catalogoServicio", {
                    params,
                });
                this.items = data.data;
                this.totalItems = data.meta.total;
                this.pageCount = data.meta.last_page;
                this.loadedMeta = true;
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loading = false;
            }
        },

    },
};
</script>

<style></style>
