<template>
    <v-dialog v-model="showModal" persistent max-width="50rem">
        <v-card>
            <v-card-title>
                <v-icon left>mdi-magnify</v-icon>BIEN EN CATÁLOGO SIGA
                <v-spacer></v-spacer>
                <v-btn @click="close()" dark fab x-small color="error">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <v-col cols="12" md="6">
                        <v-autocomplete outlined dense hide-details clearable label="GRUPO BIEN" :loading="form.busy"
                            @change="getClases()" v-on:keyup.enter="getRecords()" v-model="form.Grupo"
                            :items="entriesGrupos">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="6">
                        <v-autocomplete outlined dense hide-details clearable @change="getFamilias()" label="CLASE BIEN"
                            :loading="form.busy" v-on:keyup.enter="getRecords()" v-model="form.Clase"
                            :items="entriesClases">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="6">
                        <v-autocomplete outlined dense hide-details clearable label="FAMILIA BIEN" :loading="form.busy"
                            v-on:keyup.enter="getRecords()" v-model="form.Familia" :items="entriesFamilias">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="6">
                        <v-text-field outlined dense hide-details clearable label="CÓDIGO DEL BIEN" :loading="form.busy"
                            v-on:keyup.enter="getRecords()" v-model="form.Codigo">
                        </v-text-field>
                    </v-col>
                    <v-col cols="10" sm="10" md="10">
                        <v-text-field outlined dense hide-details clearable label="NOMBRE DEL BIEN" :loading="form.busy"
                            v-on:keyup.enter="getRecords()" v-model="form.Nombre">
                        </v-text-field>
                    </v-col>
                    <v-col cols="2" sm="2" md="2" class="text-left">
                        <v-btn fab small class="primary" @click="getRecords()" :loading="form.busy"><v-icon>mdi-magnify</v-icon></v-btn>
                    </v-col>
                </v-row>
                <v-row>
                    <v-col cols="12">
                        <v-data-table :headers="headers" :items="records" :loading="form.busy" dense disable-sort
                            loading-text="Consultando items..." class="elevation-1" disable-pagination
                            :hide-default-footer="true">
                            <template v-slot:item.codigo="{ item }">
                                {{ `${item.Grupo}.${item.Clase}.${item.Familia}.${item.ITEM_BIEN}` }}
                            </template>
                            <template v-slot:item.unidad_medida="{ item }">
                                {{ `${item.unidad_medida != null ? item.unidad_medida.ABREVIATURA : ""}` }}
                            </template>
                            <template v-slot:item.actions="{ item }">
                                <v-btn color="primary" icon x-small dark @click="addItem(item)">
                                    <v-icon>mdi-plus</v-icon>
                                </v-btn>
                            </template>
                        </v-data-table>
                    </v-col>
                </v-row>
                <v-row>
                    <v-col cols="12">
                        <div style="width='20rem;'">
                            <v-pagination :disabled="form.busy" @current-change="getRecords(false)"
                                @input="handlePageChange" v-model="pagination.current_page"
                                :length="pagination.last_page" total-visible="7">
                            </v-pagination>
                        </div>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data: () => ({
        showModal: false,
        page: 1,
        totalPages: 0,
        form: new Form({
            Grupo: null,
            Clase: null,
            Familia: null,
            Nombre: null,
            Codigo: null,
        }),
        pagination: { per_page: 6 },
        pageSize: 6,
        pageSizes: [3, 6, 9],
        records: [],
        entriesGrupos: [],
        entriesClases: [],
        entriesFamilias: [],
        entriesItems: [],
        headers: [
            { text: "Código Bien", value: "Codigo", sortable: "false", align: 'center' },
            { text: "Nombre Bien", value: "Nombre", sortable: "false" },
            { text: "U. de Medida", value: "UnidadMedidaText", align: 'center' },
            { text: "Acciones", value: "actions", sortable: false, align: 'center' },
        ],
        footerProps: {
            "disable-items-per-page": true,
        },
        reglaNull: [],
        errors: [],
    }),
    watch: {
        "form.Grupo": {
            handler: function (val, oldVal) {
                this.form.Clase = null;
            },
        },
        "form.Clase": {
            handler: function (val, oldVal) {
                this.form.Familia = null;
            },
        },
        "form.Familia": {
            handler: function (val, oldVal) {
                this.form.Codigo = null
                this.form.Nombre = null
            },
        },
    },
    mounted() {
        this.getGrupos();
    },
    methods: {
        close() {
            this.showModal = false;
            this.clear();
        },
        open() {
            this.showModal = true;
            this.getRecords();
        },
        clear() {
            this.page = 1;
            this.totalPages = 0;
            this.records = [];
            this.form.reset();
            this.form.clear();
        },
        handlePageChange(value) {
            this.page = value;
            this.getRecords(false);
        },
        handlePageSizeChange(size) {
            this.pagination.per_page = size;
            this.pagination.current_page = 1;
            this.getRecords();
        },
        async getGrupos() {
            try {
                let params = {
                    service: 'insumoGrupos'
                };
                this.form.busy = true;
                let { data } = await axios.get(`/siga/common`, { params });
                this.entriesGrupos = data;
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.form.busy = false;
                this.getRecords();
            }
        },
        async getClases() {
            if (this.isNull(this.form.Grupo)) return;
            try {
                let params = {
                    service: 'insumoClases',
                    Grupo: this.form.Grupo,
                };
                this.form.busy = true;
                let { data } = await axios.get(`/siga/common`, { params });
                this.entriesClases = data;
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.form.busy = false;
                this.getRecords();
            }
        },
        async getFamilias() {
            if (this.isNull(this.form.Grupo) || this.isNull(this.form.Clase)) return;
            try {
                let params = {
                    service: 'insumoFamilias',
                    Grupo: this.form.Grupo,
                    Clase: this.form.Clase,
                }
                this.form.busy = true;
                let { data } = await axios.get(`/siga/common`, { params });
                this.entriesFamilias = data;
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.form.busy = false;
                this.getRecords();
            }
        },
        async getRecords(reset = true) {
            if (reset) {
                this.pagination.current_page = 1;
            }
            try {
                this.form.busy = true;
                let { data } = await axios.get(`/siga/common?${this.getQueryParameters()}`);
                this.records = data.data;
                this.pagination = data.meta;
                this.pagination.per_page = parseInt(data.meta.per_page);
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.form.busy = false;
            }
        },
        getQueryParameters() {
            return QueryString.stringify({
                service: 'findInsumos',
                page: this.pagination.current_page,
                per_page: this.pagination.per_page,
                ...this.form.data(),
            });
        },
        addItem(item) {
            this.$emit("success", item);
            this.close();
        },
        swalMessage(message, title = "Advertencia!", icon = "warning") {
            Swal.fire({
                title: title,
                text: message,
                icon: icon,
                confirmButtonText: "Ok",
            });
        },
    },
};
</script>

<style></style>
