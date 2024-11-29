<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-btn class="ml-3" color="info" dark rounded x-small 
                @click="$refs.ActividadForm.open({})"
                :disabled="readonly"
                >
                <v-icon left>mdi-plus</v-icon>
                Nueva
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
                height="300px"
            >
                <template v-slot:[`item.Sort`]="{ item, index }" >
                    <v-icon @click="moveItem('up', item, index)" :disabled="index==0">mdi-arrow-up-thin</v-icon>
                    <v-icon @click="moveItem('down', item, index)" :disabled="index+1>=items.length">mdi-arrow-down-thin</v-icon>
                </template>

                <!--template v-slot:[`item.TipoItem`]="{ item, index }" >
                    <select
                        v-model="item.TipoItem"
                        
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Actividades.${index}.TipoItem`)
                        }"
                    >
                        <option
                            v-for="(x, key) in tiposDx"
                            :key="key"
                            :value="x.value"
                        >
                            {{ x.text }}
                        </option>
                    </select>
                </template-->

                <template v-slot:[`item.TipoItem`]="{ item, index }" >
                    <input
                        v-model="item.TipoItem"
                        :readonly="true"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Actividades.${index}.TipoItem`)
                        }"
                    >
                    </input>
                </template>

                <template v-slot:[`item.IdHisLab`]="{ item }" >
                    {{ getValorHis(item.IdHisLab) }}
                </template>

                <template v-slot:[`item.IdHisLab2`]="{ item }" >
                    {{ getValorHis(item.IdHisLab2) }}
                </template>

                <template v-slot:[`item.IdHisLab3`]="{ item }" >
                    {{ getValorHis(item.IdHisLab3) }}
                </template>

                <!--template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm') }}
                </template-->

                <template v-slot:[`item.Actions`]="{ item, index }">
                    <v-btn small icon v-if="!readonly">
                        <v-icon @click="removeItem(item, index)" small>mdi-delete-outline</v-icon>
                    </v-btn>
                </template>
            </v-data-table>

            <error-message :message="form.errors.get('Diagnosticos')" class="ml-2" />
        </v-card-text>
        <ActividadForm ref="ActividadForm" :IdHis="form.Id" @selected="selected" :meta="meta" :tiposDx="tiposDx" />
    </v-card>
</template>

<script>
import ActividadForm from '../Common/ActividadForm.vue';
import { mapState } from 'vuex'
export default {

    components:{
        ActividadForm
    },

    props: {
        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
        form: { type: Object },
        readonly: { type: Boolean },
    },

    data() {
        return {
            icon: 'mdi-pill',
            title: 'ACTIVIDADES',

            headers: [
                { text: 'Ordenar', value: 'Sort', width: 100, align: 'center' },
                { text: 'Orden', value: 'Orden', width: 100, align: 'center' },
                { text: 'Tipo', value: 'TipoItem', width: 100, align: 'center' },
                { text: 'Codigo', value: 'Codigo', width: 100, align: 'center' },
                { text: 'Actividad', value: 'Descripcion' },
                { text: 'Tipo Dx', value: 'TipoDx', width: 100, align: 'center' },
                { text: 'Lab 01', value: 'IdHisLab', width: 100, align: 'center' },
                { text: 'Lab 02', value: 'IdHisLab2', width: 100, align: 'center' },
                { text: 'Lab 03', value: 'IdHisLab3', width: 100, align: 'center' },
                { text: '', value: 'Actions', width: 60, align: 'center' },
            ],

            meta: {
                hisLab: [],
                TiposActividad: []
            },
            action: 'edit'
        }
    },

    mounted(){
        this.getMeta()
    },

    computed:{
        ...mapState({
            SubClasificacionesDx: state => state.repo.maestras.subclasificacionesDx,
        }),

        tiposDx(){
            return this.SubClasificacionesDx.filter( sub => sub.IdClasificacionDx == 1 ).map(sub =>{
                return {
                    value: sub.Codigo,
                    text: sub.Descripcion
                }
                    
            })
        },

    },

    methods: {
        removeItem(item, index) {
            // const index = this.items.findIndex(x => x.CodigoDx == item.CodigoDx)
            this.items.splice(index, 1)
        },

        moveItem(action, item, index) {

            if (action === 'up' && index > 0) {
                // Move item up
                this.form.Actividades.splice(index - 1, 0, item)
                this.form.Actividades.splice(index + 1, 1)
            } else if (action === 'down' && index < this.items.length - 1) {
                // Move item down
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
            this.items.push({
                Orden: this.items.length +1,
                TipoItem: data.TipoItem,
                Codigo: data.Codigo,
                Descripcion: data.Descripcion,
                TipoDx: data.TipoDx,
                IdHisLab: data.IdHisLab,
                IdHisLab2: data.IdHisLab2,
                IdHisLab3: data.IdHisLab3,
            })
            
        },

        getValorHis(Id){
            const lab =  this.meta.hisLab.find(lab => lab.value == Id);
            if(lab){
                return lab.valor
            }
            return ''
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
