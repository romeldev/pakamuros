<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
            <b>{{ title }}</b>
            <v-btn small icon color="primary" class="ml-1"
                @click="clickCrud()">
                <v-icon>mdi-plus</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
        <v-card-text>
            <v-row dense>
                <v-col cols="10" sm="8" md="5">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Buscar filtro"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @keyup.enter="getData()"
                        class="input-prepend"
                    >
                        <template #prepend>
                            <div style="width: 180px;">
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
                <v-col cols="2" sm="1" md="1" class="text-left">
                    <v-btn fab small 
                        class="primary" 
                        @click="getData()"
                    >
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>
                </v-col>
                <v-col cols="12">
                    <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                        hide-default-footer :items-per-page="itemsPerPage" density="compact" class="mt-2 mb-2 elevation-2 rounded">
                        <template v-slot:[`item.actions`]="{ item }">
                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small v-bind="attrs" v-on="on">
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list dense>
                                    <v-list-item @click="clickCrud('show', item, index)">
                                        <v-icon small left>mdi-eye</v-icon>
                                        <v-list-item-title>Ver</v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item, index)">
                                        <v-icon class="success--text" small left>mdi-pencil</v-icon>
                                        <v-list-item-title class="success--text">Editar</v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item, index)">
                                        <v-icon class="error--text" small left>mdi-delete</v-icon>
                                        <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                                    </v-list-item>
                                </v-list>
                            </v-menu>
                        </template>
                    </v-data-table>
                </v-col>
                <v-col cols="12" sm="2" md="2">
                    <v-select dense outlined
                        v-model="itemsPerPage"
                        :items="[10, 15, 30, 100]"
                        label="Ítems por página"
                        hide-details="auto"
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="10" md="10">
                    <v-pagination class="mx-auto"
                        v-model="page"
                        :length="pageCount"
                        total-visible="7"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>
<script>
export default {
    data() {
        return {
            icon: "mdi-account-box",
            title: "GESTIÓN ARCHIVERO",
            loading: false,
            form: new Form({
                BuscarPor: 'NroDocumento',
                BuscarTexto: null,
            }),
            filtros: [
                { text: 'N° Documento', value: 'NroDocumento' },
                { text: 'Apellidos y Nombres', value: 'ApellidosNombres' },
            ],
            headers: [
                { text: "N° Documento", value: "empleado.DNI", align: "center" },
                { text: "Apellido Paterno", value: "empleado.ApellidoPaterno" },
                { text: "Apellido Materno", value: "empleado.ApellidoMaterno" },
                { text: "Nombres", value: "empleado.Nombres" },
                { text: "Acciones", value: "actions", width: 100, align: "center" },
            ],

            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
            pageOptions: [10, 25, 50, 100],
        };
    },
    mounted() {
        this.getData();
    },
    methods: {

        clickCrud(action='create', item=null) {
            this.$emit('click:crud', {action, item})
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true;
                this.form.clear();
                const params = {
                ...this.form.data(),
                page: this.page,
                itemsPerPage: this.itemsPerPage,
                };
                const { data } = await this.form.get("/archivoclinico/archivero-hc", {
                params,
                });
                this.items = data.data;
                this.totalItems = data.meta.total;        
                this.pageCount = data.meta.last_page;
                
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loading = false;
            }
        },
        
        updateItem({action, item}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdEmpleado==item.IdEmpleado)
                this.items.splice(index, 1, item)                                
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdEmpleado==item.IdEmpleado)
                if (index>=0) {
                    this.items.splice(index, 1)
                }
                
            }else{
                this.getData()
            }
        },
   
    },
}

</script>
<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>