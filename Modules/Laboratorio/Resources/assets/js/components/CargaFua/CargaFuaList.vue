<template>
    <v-card outline class="mx-2 my-1">
        <v-card-title>
            <v-row>
                <v-col cols="12" class="d-flex">
                    <v-icon left>{{ icon }}</v-icon
                    >{{ title }}
                    <v-spacer></v-spacer>                    
                </v-col>
            </v-row>            
        </v-card-title>
        <v-card-text class="px-0 py-0">
            <v-divider></v-divider>
                <v-row class="pt-3">
                    <v-col class="flex" md="6">
                        <v-text-field dense outlined
                            type="search"
                            placeholder="Codigo" 
                            v-model="form.codigo" 
                            hide-details 
                            @keyup.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col class="flex" md="6">
                        <v-text-field  dense outlined
                            type="search"
                            placeholder="Examen" 
                            v-model="form.Descripcion" 
                            hide-details 
                            @keyup.enter="getData()">
                        </v-text-field>
                    </v-col>
                </v-row>
            <v-divider></v-divider>    
            <v-data-table
            :headers="headers"
            :items="items"
            :loading="loading"
            disable-sort
            disable-filtering
            hide-default-footer
            :items-per-page="itemsPerPage"
            mobile-breakpoint="0"
            >
                <template v-slot:[`item.actions`]="{ item }">                   
                    <v-btn icon>
                            <v-icon @click="clickCrud('show', item)" small>mdi-code-greater-than</v-icon>
                        </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
        <v-card-actions>
            <div style="width: 180px">
                <v-select
                dense
                outlined
                v-model="itemsPerPage"
                :items="[10, 25, 50, 100]"
                label="Registros por pagina"
                hide-details="auto"
                @change="getData()"
                ></v-select>
            </div>
            <v-pagination
                class="mx-auto"
                v-model="page"
                :length="pageCount"
                total-visible="10"
                @input="getData()"
            ></v-pagination>
        </v-card-actions>
    </v-card>
</template>
<script>

export default {
    data(){
        return {
            icon: "mdi-cogs",
            title: "Gestión carga FUA",
            loading: false,
            form: new Form({
                IdExamenPlantilla:null,
                Descripcion:null,  
                codigo:null,              
            }),
            meta:{

            },
            headers:[
                { text: "ID", value: "IdExamenPlantilla" }, 
                { text: "Codigo", value: "codigo" }, 
                { text: "Examen", value: "Descripcion" }, 
                { text: "Operaciones", value: "actions", width: 100, align: "center" },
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