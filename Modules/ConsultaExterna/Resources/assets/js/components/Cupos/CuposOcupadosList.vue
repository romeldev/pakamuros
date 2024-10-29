<template>
    <v-card outlined>
        <v-card-title>
                    <v-icon left>{{ icon }}</v-icon>
                    <b class="mt-1">{{ title }}</b>
                    <v-spacer></v-spacer>
                    <!-- <v-btn color="primary" small rounded @click="getData()">
                        <v-icon left>mdi-magnify</v-icon>
                        Buscar
                    </v-btn> -->
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="4" md="3" >
                    <v-text-field outlined clearable dense type="date" label="Periodo"
                            @keyup.enter="getData()"
                            v-model="form.Fecha"
                            hide-details="auto"
                        ></v-text-field>
                </v-col>

                <v-col cols="12" sm="8" md="4" >
                    <v-autocomplete dense outlined clearable
                    label="Médico"
                    :items="medicos"
                    v-model="form.MedicoId"
                    hide-details="auto"
                    class="input-prepend"
                    @keyup="buscarMedico($event)"
                    prepend-inner-icon="mdi-account-search"
                    @change="getData()"
                >
                </v-autocomplete>
                </v-col>

                <v-col cols="10" sm="10" md="3" >
                    <v-autocomplete outlined dense
                        :items="meta.especialidades"
                        label="Especialidad"
                        v-model="form.EspecialidadId"
                        @change="getData()"
                        hide-details="auto" clearable ></v-autocomplete>
                </v-col>
                <v-col cols="2" sm="2" md="2" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>

                <!--v-col cols="12" sm="3">
                    <v-autocomplete outlined dense
                        label="Consultorios" v-model="form.IdServicio" hide-details="auto"
                        :error="form.errors.has('IdServicio')" clearable
                        :error-message="form.errors.get('IdServicio')"></v-autocomplete>
                </v-col-->
                <v-col cols="12" class="mb-2 mt-2">
                    <v-data-table dense :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                        hide-default-footer :items-per-page="itemsPerPage" class="elevation-2 rounded" density="compact">


                        <template v-slot:[`item.medico`]="{ item }">
                            {{ item.medico | capitalize }}
                        </template>

                        <template v-slot:[`item.empleado`]="{ item }">
                            {{ item.empleado | capitalize }}
                        </template>

                        <template v-slot:[`item.FechaRegistro`]="{ item }">
                            {{ item.FechaRegistro+" "+item.HoraRegistro }}
                        </template>

                        <template v-slot:[`item.GeneraOrdenMedica`]="{ item }">
                            <v-icon small color="green" v-if="item.GeneraOrdenMedica">mdi-check-bold</v-icon>
                        </template>

                        <template v-slot:[`item.action`]="{ item }">
                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on"
                                    >
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>

                                <v-list dense>
                                    <v-list-item @click="deleteCupo(item.Id)">
                                        <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" left>mdi-delete</v-icon>
                                            Eliminar
                                        </v-list-item-title>
                                    </v-list-item>
                                </v-list>
                            </v-menu>

                            <!-- <v-btn
                                x-small
                                color="error"
                                dark
                                @click="deleteCupo(item.Id)"
                                >
                                Eliminar
                            </v-btn> -->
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
                        v-model="page"
                        :length="pageCount"
                        total-visible="7"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>

        </v-card-text>
        <!-- <v-card-actions>
            <div style="width: 180px">
                <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Registros por pagina"
                    hide-details="auto" @change="getData()"></v-select>
            </div>
            <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="10"
                @input="getData(false)"></v-pagination>
        </v-card-actions> -->
    </v-card>
</template>
<script>
export default {
    data() {
        return {
            icon: "mdi-folder-lock",
            title: "Cupos Ocupados",
            loading: false,
            form: new Form({
                Fecha: null,
                EspecialidadId: null,
                MedicoId: null,

            }),
            medicos: [],
            meta: {
                especialidades: [],
            },

            headers: [
                { text: "Fecha", value: "Fecha", align: "center"  },
                { text: "Profesional de la Salud", value: "Medico", align: "center"  },
                { text: "Servicio", value: "Especialidad", align: "center"  },
                { text: "Consultorio", value: "Servicio", align: "center"  },
                { text: "Hora Inicio", value: "HoraInicio", align: "center"  },
                { text: "Hora Fin", value: "HoraFin", align: "center"  },
                { text: "Ocupado Por", value: "Empleado", align: "center"  },
                { text: "Fecha Registro", value: "FechaRegistro", align: "center"  },
                { text: "Acciones", value: "action", width: 100, align: "center" },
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
    this.getMeta();
  },
  methods: {
    async buscarMedico(event){
        const dato = event.target.value
        if (dato.length >= 4) {
            try {
                const {data} = await axios.post('/programacion/buscar-medico',{
                data : event.target.value
            });
            this.medicos = data
            } catch (error) {
                this.$toast("error", error.message);
            }
        }

    },

    async deleteCupo(id){
        if (confirm("¿Estás seguro de eliminar el cupo?")) {
            try {
                const data= await this.form.get("/externa/cupo-ocupado-delete?id="+id);
                if (data) {
                    const index = this.items.findIndex(e => e.Id == id);
                    if (index>=0) this.items.splice(index,1);
                }
                this.$toast("success", 'Registro eliminado!!');
            } catch (error) {
                this.$toast("error", error.message);
            }
        }

    },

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
        const { data } = await this.form.get("/externa/cupos-ocupados-list", {
          params,
        });

        this.items = data.data
        this.totalItems = data.meta.total
        this.pageCount = data.meta.last_page;

      } catch (error) {
        this.loading = false;
        this.$toast("error", error.message);
      } finally {
        this.loading = false;
      }
    },


    async getMeta() {
        try {
            this.loadingMeta = true;
            const params = {service: "getMetaCuposOcupados"};
            const { data } = await this.form.get("/ce/common", { params });
            this.meta = data;
            //this.loadedMeta = true;
        } catch (error) {
            this.$toast("error", error.message);
        } finally {
            //this.loadingMeta = false;
        }
    },

  },
}

</script>
<style scoped>
</style>
