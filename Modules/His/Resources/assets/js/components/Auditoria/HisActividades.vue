<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left :size="20">{{icon}}</v-icon>
            {{ title }}
            <v-btn class="ml-2" color="info" dark rounded x-small 
                v-if="auditorModificar"
                @click="$refs.ActividadForm.open({})"
                :disabled="readMode"
                >
                <v-icon small>mdi-plus</v-icon>
                &nbsp;Nueva
            </v-btn>
            <v-btn class="ml-2" x-small icon
                :loading="loadedActiviades"   
                @click="getDataAtencion(form?.IdAtencion)">
                <v-icon color="primary" small>
                    mdi-sync
                </v-icon>
            </v-btn>
        </v-card-subtitle>

        <v-card-text class="px-0 py-0">
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.Sort`]="{ item, index }" >
                    <v-icon @click="moveItem('up', item, index)" :disabled="index==0">mdi-arrow-up-thin</v-icon>
                    <v-icon @click="moveItem('down', item, index)" :disabled="index+1>=items.length">mdi-arrow-down-thin</v-icon>
                </template>

                <template v-slot:[`item.TipoItem`]="{ item, index }" >
                    <input
                        v-model="item.TipoItem"
                        :readMode="true"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Actividades.${index}.TipoItem`)
                        }"
                    >
                    </input>
                </template>

                <template v-slot:[`item.TipoDx`]="{ item, index }" >
                    {{ item.TipoDx }}
                    <error-message class="ml-2" :message="form.errors.get(`Actividades.${index}.TipoDx`)"></error-message>
                </template>

                <template v-slot:[`item.Lab1`]="{ item, index }" >
                    {{ (item.Lab1?.Codigo == LAB_NUMERIC && item.Lab1?.Estado == '1' )  ? item.LabsNumericos[0] : item.Lab1?.Valor}}
                    <error-message class="ml-2" :message="form.errors.get(`Actividades.${index}.Lab1`)"></error-message>
                </template>

                <template v-slot:[`item.Lab2`]="{ item, index }" >
                    {{ (item.Lab2?.Codigo == LAB_NUMERIC && item.Lab2?.Estado == '1')  ? item.LabsNumericos[1] : item.Lab2?.Valor}}
                    <error-message class="ml-2" :message="form.errors.get(`Actividades.${index}.Lab2`)"></error-message>
                </template>

                <template v-slot:[`item.Lab3`]="{ item, index }" >
                    {{ (item.Lab3?.Codigo == LAB_NUMERIC && item.Lab3?.Estado == '1')  ? item.LabsNumericos[2] : item.Lab3?.Valor}}
                    <error-message class="ml-2" :message="form.errors.get(`Actividades.${index}.Lab3`)"></error-message>
                </template>

                <template v-slot:[`item.Actions`]="{ item, index }">
                    <v-btn small icon :disabled="readMode">
                        <v-icon @click="removeItem(item, index)" color="error" small>mdi-delete</v-icon>
                    </v-btn>
                    <v-btn small icon v-if="action=='delete-actividad'">
                        <v-icon @click="$refs.actividadEliminar.addItem(item, index)" small>mdi-delete-outline</v-icon>
                    </v-btn>
                </template>
            </v-data-table>

            <error-message :message="form.errors.get('Diagnosticos')" class="ml-2" />
            <br>
            <!--ActividadesEliminar ref="actividadEliminar" :meta="meta" :form="form"/-->
        </v-card-text>
        <ActividadForm ref="ActividadForm" :IdHis="form.Id" @selected="selected" :meta="meta" :tiposDx="tiposDx" />

    </v-card>
</template>

<script>
import ActividadForm from '../Common/ActividadForm.vue';
import { mapState } from 'vuex'
//import ActividadesEliminar from './ActividadesEliminar.vue';
export default {

    components:{
        ActividadForm,
        //ActividadesEliminar
    },

    props: {
        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
        form: { type: Object },
        readonly: { type: Boolean },
        action: { type: String, default:null}
    },

    data() {
        return {
            icon: 'mdi-pill',
            title: 'ACTIVIDADES',

            headers: [
                { text: 'Ordenar', value: 'Sort', width: 100, align: 'center' },
                { text: 'Orden', value: 'Orden', width: 100, align: 'center' },
                { text: 'Tipo', value: 'TipoItem', width: 100, align: 'center' },
                { text: 'Código', value: 'Codigo', width: 100, align: 'center' },
                { text: 'Actividad', value: 'Descripcion' },
                { text: 'Tipo Dx', value: 'TipoDx', width: 100, align: 'center' },
                { text: 'Lab 01', value: 'Lab1', width: 100, align: 'center' },
                { text: 'Lab 02', value: 'Lab2', width: 100, align: 'center' },
                { text: 'Lab 03', value: 'Lab3', width: 100, align: 'center' },
                { text: 'Acciones', value: 'Actions', width: 60, align: 'center' },
            ],

            meta: {
                hisLab: [],
                TiposActividad: []
            },
            LAB_NUMERIC: 999999,
            loadedActiviades: false,
        }
    },

    mounted(){
        this.getMeta()        
    },

    computed:{
        ...mapState({
            SubClasificacionesDx: state => state.repo.maestras.subclasificacionesDx,
        }),

        readMode(){
            return this.readonly || this.form.Doc?.IsSigned
        },

        tiposDx(){
            return this.SubClasificacionesDx.filter( sub => sub.IdClasificacionDx == 1 ).map(sub =>{
                return {
                    value: sub.Codigo,
                    text: sub.Descripcion
                }
                    
            })
        },

        auditorModificar(){
            return this.$canItem('HisAuditor', 'Modificar')
        },

    },

    methods: {
        removeItem(item, index) {
            this.items.splice(index, 1)
        },

        moveItem(action, item, index) {

            if (action === 'up' && index > 0) {
                this.form.Actividades.splice(index - 1, 0, item)
                this.form.Actividades.splice(index + 1, 1)
            } else if (action === 'down' && index < this.items.length - 1) {
                this.form.Actividades.splice(index + 2, 0, item)
                this.form.Actividades.splice(index, 1)
            }

            // calcular nuevo orden dx
            this.form.Actividades.forEach((act, key) => {
                act.Orden = key + 1
            })
        },

        selected(data){
            
            const actividad = this.items.find(item => item.Codigo === data.Codigo)
            if(actividad) {
                this.$toast('warning', `La actividad ${actividad.Descripcion} ya esta agregada.`)
                return
            }

            const LabsNumericos =  [data?.LabNumeric,data?.Lab2Numeric,data?.Lab3Numeric]
            this.items.push({
                Orden: this.items.length +1,
                TipoItem: data.TipoItem,
                TipoAct: data.TipoAct,
                Codigo: data.Codigo,
                Descripcion: data.Descripcion,
                TipoDx: data.TipoDx,
                IdHisLab: data.IdHisLab,
                Lab1: this.getLab(data.IdHisLab),
                IdHisLab2: data.IdHisLab2,
                Lab2: this.getLab(data.IdHisLab2),
                IdHisLab3: data.IdHisLab3,
                Lab3: this.getLab(data.IdHisLab3),
                LabsNumericos: LabsNumericos,
                ValorNumericoLabs: LabsNumericos.join(";"),
            })
            
        },

        getLab(Id){
            if(!Id) return null
            const lab =  this.meta.hisLab.find(lab => lab.value == Id)            
            if(lab) return lab.data
            return null
        },

        async getMeta() {
            try {
                this.loadingMeta = true;
                const params = {service: "getMetaLabList"};
                const { data } = await this.form.get("/his/common", { params });
                this.meta = data;
                this.loadedMeta = true
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loadingMeta = false
                this.loadedMeta = false
            }
        },

        async getDataAtencion(idAtencion){
            try{
                this.loadedActiviades = true
                const params = {
                    'idAtencion' : idAtencion
                };
                const { data } = await this.form.get("/his/atencion",{ params })
                if (data) {
                    this.form.Actividades =  data.data.Actividades
                }
                this.$toast('info','Se revirtieron los cambios')
            }catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loadedActiviades = false
            }
        },
    }
}
</script>

<style scoped>
    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }
</style>
