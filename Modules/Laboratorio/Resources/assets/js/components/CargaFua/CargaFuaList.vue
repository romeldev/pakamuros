<template>
    <v-card class="elevation-0">
        <v-card-title>
                    <v-icon left>{{ icon }}</v-icon
                    >{{ title }}
                    <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
        <v-card-text>
                <v-row dense>
                    <v-col cols="12" sm="5" md="4">
                        <v-text-field dense outlined
                            type="search" clearable
                            label="Código" 
                            v-model="form.codigo" 
                            hide-details 
                            @keyup.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="10" sm="6" md="5">
                        <v-text-field  dense outlined
                            type="search" clearable
                            label="Examen" 
                            v-model="form.Descripcion" 
                            hide-details 
                            @keyup.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="2" sm="1" md="1">
                        <v-btn class="primary" fab small @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                    </v-col>
                    <v-col cols="12" class="mt-2 mb-2">
                        <v-data-table
                            :headers="headers"
                            :items="items"
                            :loading="loading"
                            disable-sort
                            disable-filtering
                            hide-default-footer
                            class="elevation-2 rounded"
                            :items-per-page="itemsPerPage"
                            >
                            <template v-slot:[`item.actions`]="{ item }">                   
                                <v-btn icon dark small>
                                        <v-icon @click="clickCrud('show', item)" color="success">mdi-eye</v-icon>
                                    </v-btn>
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
    data(){
        return {
            icon: "mdi-cogs",
            title: "GESTIÓN CARGA FUA",
            loading: false,
            form: new Form({
                IdExamenPlantilla:null,
                Descripcion:null,  
                codigo:null,              
            }),
            meta:{

            },
            headers:[
                { text: "ID", value: "IdExamenPlantilla", align: "center" }, 
                { text: "Código", value: "codigo", align: "center" }, 
                { text: "Examen", value: "Descripcion" }, 
                { text: "Acciones", value: "actions", width: 100, align: "center" },
            ],
            loadedMeta:false,
            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
            pageOptions: [10, 25, 50, 100],
        };      
    },
    mounted(){
        this.getData();
    },
    methods:{
        clickCrud(action = "create", item = null) {

            this.$emit("click:crud", { action, item });
        },
        
        async getData() {
            try {
                this.loading = true;
                const params = {
                    ...this.form.data(),
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                };
                const { data } = await this.form.get("/laboratorio/listar-examenes-plantillas", {params,});       
                this.items = data.data;
                this.totalItems = data.meta.total; 
                this.pageCount = data.meta.last_page;
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loading = false;
            }
        },
        
        test(item) {
            console.log(item);
        },

        // updateItem({ action, item }) { 
        //      this.getData();
        // },
    },

};
</script> 