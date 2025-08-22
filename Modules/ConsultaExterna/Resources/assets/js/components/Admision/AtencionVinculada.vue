<template>
    <v-card outlined :loading="loading">
        <v-card-subtitle class="d-flex py-2">
            <b>ATENCIÓN VINCULADA</b> 
            <!-- {{ form.IdServicioIngreso }} -->
            <!--v-btn color="info" x-small
                @click="buscarReceta('ver')"
                v-if="disabled && form.IdRecetaV"
            >
                <v-icon small>mdi-table-eye</v-icon>
            </v-btn-->

            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="my-0"></v-divider>
        <v-card-text class="pa-0">
            <v-tabs background-color="#0c3d5b" dark class="ma-0"
                v-model="tab"
                align-tabs="center"
                >
                <v-tab>Orden</v-tab>
                <v-tab>Diagnósticos</v-tab>
                <v-tab>Procedimientos</v-tab>
            </v-tabs>
            <v-tabs-items v-model="tab" class="pa-3 pt-0">
                <v-tab-item>
                    <v-row class="mt-2">
                        <v-col cols="12" class="pb-0">
                            <label>
                                <input type="checkbox"
                                @change="OrdenExterna"
                                :disabled="disabled"
                                v-model="form.OrdenExterna"  />
                                Con orden externa
                            </label>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="N° Orden"
                                v-model="form.IdRecetaV"
                                hide-details="auto"
                                :error="form.errors.has('IdRecetaV')"
                                :error-messages="form.errors.get('IdRecetaV')"
                                @keypress="onlyNumber($event)"
                                maxlength="10"
                                :disabled="disabled || form.OrdenExterna || tieneProcedimientos"
                                @keyup.enter="buscarReceta('validar')"
                            >
                                <template #append>
                                    <v-icon @click="buscarReceta('validar')" v-if="!tieneProcedimientos && !form.OrdenExterna" :disabled="disabled" color="primary">mdi-magnify</v-icon>
                                    <v-icon @click="resetReceta()" v-if="tieneProcedimientos && !disabled" small color="error">mdi-delete</v-icon>
                                </template>
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" v-if="form.SincronizaLab == '1'">
                            <v-autocomplete  dense outlined clearable
                                :disabled="disabled"
                                :items="meta.empleados"
                                label="Usuario Toma Prueba"
                                v-model="form.IdEmpleadoPrueba"
                                hide-details="auto"
                                :error="form.errors.has('IdEmpleadoPrueba')"
                                :error-messages="form.errors.get('IdEmpleadoPrueba')"
                            ></v-autocomplete >
                        </v-col>
                        <v-col cols="12" v-if="form.SincronizaLab == '1'">
                            <label class="grey--text">Es programa </label>
                            <v-radio-group
                                :disabled="disabled"
                                class="mt-0"
                                v-model="form.EsPrograma"
                                row
                                >
                                <v-radio
                                    label="Si"
                                    value="1"
                                    >
                                </v-radio>
                                <v-radio
                                    label="No"
                                    value="0"
                                ></v-radio>
                            </v-radio-group>
                        </v-col>
                    </v-row>
                </v-tab-item>

                <v-tab-item>

                    <v-row class="mt-1">
                        <!-- DIAGNOSTICOS -->
                        <v-col cols="12" sm="12" v-if="form.OrdenExterna">
                            <SelectDx
                                v-if="form.OrdenExterna"
                                ref="SelectDx"
                                :IdFuenteFinanciamiento="form.IdFuenteFinanciamiento"
                                @change="changeDiagnostico"
                                return-object :itemsPerPage="this.itemsPerPage"
                                :readonly="disabled"

                            />
                            <error-message class="ml-2" :message="this.form.errors.get('Diagnosticos')"></error-message>
                        </v-col>
                        <v-col cols="12">
                            <v-data-table disable-sort disable-filtering hide-default-footer
                                
                                :headers="headersDx" dense
                                :items="form.Diagnosticos"
                                :items-per-page="20"
                                class="rounded elevation-2">

                                <template v-slot:[`item.Nombre`]="{ item }">
                                    <span>{{ item.Nombre.substring(0, 70) | capitalize }}</span>
                                </template>
                                <template v-slot:[`item.IdSubClasificacionDx`]="{ item, index }" >
                                    <select
                                        :disabled="disabled"
                                        v-model="item.IdSubClasificacionDx"
                                        :class="{
                                            'input-cell': true,
                                            'input-invalid': form.errors.has(`Diagnosticos.${index}.IdSubClasificacionDx`)
                                        }"
                                    >
                                        <option
                                            v-for="(x, key) in meta.subClasificacionDx.filter(x => x.IdClasificacionDx==IdClasificacionDx)"
                                            :key="key"
                                            :value="x.value"
                                        >
                                            {{ x.text }}
                                        </option>
                                    </select>
                                </template>

                                <template v-if="!disabled" v-slot:[`item.delete`]="{ item }">
                                    <v-btn icon x-small @click="removeDxProc(item,'Dx')">
                                        <v-icon color="red" small>mdi-delete</v-icon>
                                    </v-btn>
                                </template>

                            </v-data-table>
                        </v-col>
                    </v-row>

                </v-tab-item>

                <v-tab-item>
                    <v-row class="mt-1">
                        <!-- PROCEDIMIENTOS -->
                        <v-col cols="12" sm="12" v-if="form.OrdenExterna && form.IdTipoFinanciamiento && form.IdServicioIngreso">
                            <SelectProcedimiento label="Procedimiento"
                                v-if="form.OrdenExterna && form.IdTipoFinanciamiento && form.IdServicioIngreso"
                                ref="SelectProcedimiento"
                                :IdTipoFinanciamiento="form.IdTipoFinanciamiento"
                                :IdServicioIngreso="form.IdServicioIngreso"
                                @change="changeProcedimiento"
                                return-object :itemsPerPage="this.itemsPerPage"
                                :readonly="disabled"
                            />
                            <error-message class="ml-2" :message="this.form.errors.get('Procedimientos')"></error-message>
                        </v-col>
                        <v-col cols="12">
                            <v-data-table disable-sort disable-filtering hide-default-footer
                                dense
                                :headers="headersProc"
                                :items="form.Procedimientos"
                                :items-per-page="20"
                                class="rounded elevation-2">

                                <template v-slot:[`item.Nombre`]="{ item }">
                                    <span>{{ item.Nombre.substring(0, 50) | capitalize }}</span>
                                </template>
                                <template v-slot:[`item.IdDiagnostico`]="{ item, index }" >
                                    <select
                                        v-model="item.IdDiagnostico"
                                        :disabled="disabled"
                                        :class="{
                                            'input-cell': true,
                                            'input-invalid': form.errors.has(`Procedimientos.${index}.IdDiagnostico`)
                                        }"
                                    >
                                        <option
                                            v-for="(x, key) in form.Diagnosticos"
                                            :key="key"
                                            :value="x.IdDiagnostico"
                                        >
                                            {{ x.Nombre }}
                                        </option>
                                    </select>
                                </template>

                                <template v-slot:[`item.Cantidad`]="{ item, index }" >
                                    <input
                                        v-model="item.Cantidad"
                                        :readonly="disabled"
                                        :class="{
                                            'input-cell': true,
                                            'input-invalid': form.errors.has(`Procedimientos.${index}.Cantidad`)
                                        }"
                                    >
                                </template>
                                <template v-slot:[`item.Precio`]="{ item, index }" >
                                    <input
                                        v-model="item.Precio"
                                        readonly
                                        :class="{
                                            'input-cell': true,
                                            'input-invalid': form.errors.has(`Procedimientos.${index}.Precio`)
                                        }"
                                    >
                                </template>

                                <template v-if="!disabled" v-slot:[`item.delete`]="{ item }">
                                    <v-btn icon x-small @click="removeDxProc(item,'Proc')">
                                        <v-icon color="red" small>mdi-delete</v-icon>
                                    </v-btn>
                                </template>

                            </v-data-table>
                        </v-col>
                    </v-row>
                </v-tab-item>

            </v-tabs-items>

        </v-card-text>
        <RecetaVinculada ref="RecetaVinculada"/>
    </v-card>
</template>

<script>
import SelectProcedimiento from '@moduleCE/components/Procedimiento/SelectProcedimiento.vue'
import SelectDx from '@moduleCommon/components/Select/SelectDx.vue'
import RecetaVinculada from './RecetaVinculada.vue'
import { readonly } from 'vue'

export default {
    props: {
        form: { type: Object, default: {}},
        meta: { type: Object, default: {}},
        disabled: { type: Boolean, default: true }
    },

    components:{
        SelectProcedimiento,
        SelectDx,
        RecetaVinculada
    },

    data(){
        return {
            tab: 0,
            loading: false,
            itemsPerPage: 4,

            headersDx: [
                { text: "Diagnóstico", value: "Nombre" },
                { text: "Tipo", value: "IdSubClasificacionDx",align: "center" },
                { text: "Acciones", value: "delete", align: "center" },
            ],
            headersProc: [
                { text: "Procedimiento", value: "Nombre" },
                { text: "Diagnóstico", value: "IdDiagnostico", align: "center" },
                { text: "Cant. Solicitada", value: "Cantidad", align: "center" },
                { text: "Precio", value: "Precio", align: "center" },
                { text: "Acciones", value: "delete", align: "center" },
            ],

            IdClasificacionDx: 1,
        }
    },

    computed: {

        tieneProcedimientos(){
            return this.form.Procedimientos.length > 0
        }
    },

    methods:{
        onlyNumber(event) {
            const charCode = event.which ? event.which : event.keyCode;

            // Permitir números (0-9) y guion (-)
            if (
                (charCode < 48 || charCode > 57) // no es número
            ) {
                event.preventDefault();
            }
        },
        changeDiagnostico(data) {

            let dx = {
                'IdDiagnostico'    : null,
                'Nombre'           : null,
                'IdClasificacionDx': 1,
            }

            if(data) {

                const existe      = this.form.Diagnosticos.findIndex(x => x.IdDiagnostico == data.IdDiagnostico)
                if (existe >= 0) {
                    this.$toast("info", "Diagnostico ya registrado")
                    this.$refs.SelectDx.$refs.autocomplete.internalValue = null
                    return
                }
                dx.IdDiagnostico = data.IdDiagnostico
                dx.Nombre = data.Codigo+' '+data.Descripcion
                this.form.Diagnosticos.push(dx)

            }
            this.$refs.SelectDx.$refs.autocomplete.internalValue = null
        },

        changeProcedimiento(data){

            if (!data) return;

            // Si no está disponible o precio es null -> mostrar mensaje y no permitir selección
            if (data.Precio === null) {
                this.$toast("warning", "Este Procedimiento no tiene Precio para este financiamiento", { timeout: 5000 });
                this.$refs.SelectProcedimiento.$refs.autocomplete.internalValue = null;
                return;
            }
            let proc = {
                'IdProducto'    : null,
                'Nombre'        : null,
                'Precio'        : null
            }

            if(data) {

                const existe      = this.form.Procedimientos.findIndex(x => x.IdProducto == data.IdProducto)
                if (existe >= 0) {
                    this.$toast("info", "Procedimiento ya registrado")
                    this.$refs.SelectProcedimiento.$refs.autocomplete.internalValue = null
                    return
                }
                proc.IdProducto = data.IdProducto
                proc.Nombre = data.Codigo+' '+data.Nombre
                proc.Precio = data.Precio
                this.form.Procedimientos.push(proc)
            }
            this.$refs.SelectProcedimiento.$refs.autocomplete.internalValue = null



        },

        removeDxProc(item, tipo){

            if (tipo == 'Dx') {
                const index = this.form.Diagnosticos.findIndex(x => x.IdDiagnostico == item.IdDiagnostico)
                if(index >= 0){
                    
                    const procedimiento = this.form.Procedimientos.find(x => x.IdDiagnostico == item.IdDiagnostico)
                    if(procedimiento){
                        this.$toast("info", "Diagóstico esta vinculado a un procedimiento")
                        return
                    } //procedimiento.IdDiagnostico = null

                    this.form.Diagnosticos.splice(index, 1)
                    this.$toast("success", "Diagóstico eliminado")
                }
            }
            if(tipo == 'Proc'){
                const index = this.form.Procedimientos.findIndex(x => x.IdProducto == item.IdProducto)
                if(index >= 0){
                    this.form.Procedimientos.splice(index, 1)
                    this.$toast("success", "Procedimiento eliminado")
                }
            }

        },

        errorTab(validationErrors){

            for (const [field, messages] of Object.entries(validationErrors)) {
                if(field == 'IdRecetaV' || field == 'IdEmpleadoPrueba'){
                    this.tab = 0
                    return
                }
                if(field.substring(0,4) == 'Diag'){
                    this.tab = 1
                    return
                }
                if(field.substring(0,4) == 'Proc'){
                    this.tab = 2
                    return
                }
            }
        },

        async buscarReceta(action){

            try {
                this.loading = true
                this.form.Diagnosticos = []
                this.form.Procedimientos = []

                const params = {
                    IdRecetaV: this.form.IdRecetaV,
                    IdPaciente: this.form.Paciente.IdPaciente,
                    IdAtencion: this.form.IdAtencion,
                    IdServicioIngreso: this.form.IdServicioIngreso,
                    action: action
                }
                const {data} = await this.form.get(`/externa/receta-vinculada`, {params})
                // normalizar a array por si el backend devolvió un object con índices 1..N
                const dxArray = Array.isArray(data.Diagnosticos) ? data.Diagnosticos : Object.values(data.Diagnosticos || {})
                const procArray = Array.isArray(data.Procedimientos) ? data.Procedimientos : Object.values(data.Procedimientos || {})

                // puedes reemplazar el array completo (más simple y reactivo)
                this.form.Diagnosticos = dxArray
                this.form.Procedimientos = procArray
                        console.log('Se cargaron', data.Procedimientos)
                        if(procArray.length > 0){
                    this.tab = 2
                    this.$toast('success', 'Orden extraida')
                } else this.$toast('info', 'Orden sin resultados')

            } catch (error) {
                if (error.response && error.response.status != 422) {
                    this.$toast("error", error.message);
                }
                console.error(error.message)
            } finally {
                this.loading = false
            }
        },

        OrdenExterna(){
            this.form.Diagnosticos = []
            this.form.Procedimientos = []
            if(this.form.OrdenExterna) this.form.IdRecetaV = ''
        },

        resetReceta(){
            this.form.IdRecetaV = null
            this.form.Diagnosticos = []
            this.form.Procedimientos = []
        }
    }
}
</script>

<style scoped>
    .input-cell {

        width: 100% !important;
        outline: 0 !important;

        text-align-last:center !important;
        background-color: #f1f1f1;
    }
    .input-cell:focus {
            border: solid;
            border-width: 1px !important;
            border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }

    .custom-label >>> .v-label {
        margin-bottom: 0 !important;
    }
</style>