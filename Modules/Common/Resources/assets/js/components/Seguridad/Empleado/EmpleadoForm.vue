<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row class="mt-1">

                    <v-col cols="12">
                        <v-row>
                            <!-- Foto -->
                            <v-col cols="12" sm="4" md="3">
                                <v-card max-width="120" class="mx-auto">
                                    <img :src="`data:image/jpeg;base64,${form.Imagen}`" width="100%" v-if="form.Imagen" />
                                    <!-- <img src="/img/avatar-vector.jpg" width="100%" v-else /> -->
                                    <img src="/img/avatar3.png" width="100%" v-else />
                                </v-card>
                            </v-col>
                            <v-col cols="12" sm="8" md="9">
                                <v-row>
                                    <!-- IdTipoDocumento -->
                                    <v-col cols="12" sm="6">
                                        <v-select dense outlined
                                            :items="meta.tiposDocumentos"
                                            label="Tipo documento"
                                            v-model="form.IdTipoDocumento"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoDocumento')"
                                            :error-messages="form.errors.get('IdTipoDocumento')"
                                            :readonly="readonly"
                                        ></v-select>
                                    </v-col>
                                    <!-- NroDocumento -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            label="N° Documento"
                                            v-model="form.NroDocumento"
                                            hide-details="auto"
                                            :error="form.errors.has('NroDocumento')"
                                            :error-messages="form.errors.get('NroDocumento')"
                                            :readonly="readonly"
                                            @keyup.enter="consultaIdentidad()"
                                            :loading="loadingIdentidad"
                                            :append-icon="action=='create' || action=='edit'? 'mdi-magnify': null"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- DNI -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            label="DNI"
                                            v-model="form.Dni"
                                            hide-details="auto"
                                            :error="form.errors.has('Dni')"
                                            :error-messages="form.errors.get('Dni')"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- CodigoPlanilla -->
                                    <!-- <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            label="CodigoPlanilla"
                                            v-model="form.CodigoPlanilla"
                                            hide-details="auto"
                                            :error="form.errors.has('CodigoPlanilla')"
                                            :error-messages="form.errors.get('CodigoPlanilla')"
                                            :readonly="readonly"
                                        ></v-text-field>
                                    </v-col> -->
                                     <!-- Nombres -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            label="Nombres"
                                            v-model="form.Nombres"
                                            hide-details="auto"
                                            :error="form.errors.has('Nombres')"
                                            :error-messages="form.errors.get('Nombres')"
                                            :readonly="readonly"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- ApellidoPaterno -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            label="Apellido paterno"
                                            v-model="form.ApellidoPaterno"
                                            hide-details="auto"
                                            :error="form.errors.has('ApellidoPaterno')"
                                            :error-messages="form.errors.get('ApellidoPaterno')"
                                            :readonly="readonly"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- ApellidoMaterno -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            label="Apellido materno"
                                            v-model="form.ApellidoMaterno"
                                            hide-details="auto"
                                            :error="form.errors.has('ApellidoMaterno')"
                                            :error-messages="form.errors.get('ApellidoMaterno')"
                                            :readonly="readonly"
                                        ></v-text-field>
                                    </v-col>
                                    <v-col cols="12" sm="12">
                                        <v-autocomplete dense outlined
                                            label="Pais" clearable
                                            :items="meta.paises"
                                            v-model="form.pais"
                                            hide-details="auto"
                                            :error="form.errors.has('pais')"
                                            :error-messages="form.errors.get('pais')"
                                            :readonly="readonly"
                                        ></v-autocomplete>
                                    </v-col>
                                </v-row>
                            </v-col>
                        </v-row>
                    </v-col>
                    <!--
                    <v-col cols="12" sm="6">
                        <v-autocomplete dense outlined
                            label="Nivel de Área" clearable
                            :items="meta.TipoArea"
                            v-model="form.IdTipoArea"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoArea')"
                            :error-messages="form.errors.get('IdTipoArea')"
                            :readonly="readonly"
                            @change="onTipoAreaChange"
                        ></v-autocomplete>
                    </v-col>
                    <v-col cols="12" sm="6">
                        :items="meta.AreaTrabajo"
                        <v-autocomplete dense outlined
                            label="Área Específica" clearable

                            :items="filteredAreas"
                            v-model="form.IdAreaTrabajo"
                            hide-details="auto"
                            :error="form.errors.has('IdAreaTrabajo')"
                            :error-messages="form.errors.get('IdAreaTrabajo')"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>-->
                    <!-- Telefono -->
                    <v-col cols="12" sm="4">
                        <v-text-field dense outlined
                            label="Telefono"
                            v-model="form.Telefono"
                            hide-details="auto"
                            :error="form.errors.has('Telefono')"
                            :error-messages="form.errors.get('Telefono')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- Correo -->
                    <v-col cols="12" sm="4">
                        <v-text-field dense outlined
                            label="Correo"
                            v-model="form.Correo"
                            hide-details="auto"
                            :error="form.errors.has('Correo')"
                            :error-messages="form.errors.get('Correo')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- FechaNacimiento -->
                    <v-col cols="12" sm="4">
                        <v-text-field dense outlined
                            type="date"
                            label="F.Nacimiento"
                            v-model="form.FechaNacimiento"
                            hide-details="auto"
                            :error="form.errors.has('FechaNacimiento')"
                            :error-messages="form.errors.get('FechaNacimiento')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- IdTipoSexo -->
                    <v-col cols="12" sm="4">
                        <v-autocomplete dense outlined
                            :items="meta.tiposSexo"
                            label="Sexo"
                            v-model="form.IdTipoSexo"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoSexo')"
                            :error-messages="form.errors.get('IdTipoSexo')"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <!-- IdTipoEmpleado -->
                    <v-col cols="12" sm="4">
                        <v-autocomplete dense outlined
                            :items="meta.tiposEmpleados"
                            label="Tipo empleado"
                            v-model="form.IdTipoEmpleado"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoEmpleado')"
                            :error-messages="form.errors.get('IdTipoEmpleado')"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <!-- IdCondicionTrabajo -->
                    <v-col cols="12" sm="4">
                        <v-select dense outlined
                            :items="meta.condicionesTrabajo"
                            label="Condicion trabajo"
                            v-model="form.IdCondicionTrabajo"
                            hide-details="auto"
                            :error="form.errors.has('IdCondicionTrabajo')"
                            :error-messages="form.errors.get('IdCondicionTrabajo')"
                            :readonly="readonly"
                        ></v-select>
                    </v-col>
                    <!-- IdTipoDestacado -->
                    <v-col cols="12" sm="4">
                        <v-select dense outlined
                            :items="meta.tiposDestacados"
                            label="Tipo destacado"
                            v-model="form.IdTipoDestacado"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoDestacado')"
                            :error-messages="form.errors.get('IdTipoDestacado')"
                            :readonly="readonly"
                        ></v-select>
                    </v-col>
                    <!-- Usuario -->
                    <v-col cols="12" sm="4">
                        <v-text-field dense outlined
                            label="Usuario"
                            v-model="form.Usuario"
                            hide-details="auto"
                            :error="form.errors.has('Usuario')"
                            :error-messages="form.errors.get('Usuario')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- Password -->
                    <v-col cols="12" sm="4">
                        <v-text-field dense outlined
                            label="Contraseña"
                            v-model="form.Password"
                            hide-details="auto"
                            :error="form.errors.has('Password')"
                            :error-messages="form.errors.get('Password')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>

                    <v-col cols="12">
                        <v-card flat>
                            <v-tabs v-model="tab"
                                fixed-tabs
                                background-color="grey darken-1"
                                dark
                            >
                                <v-tab>Roles</v-tab>
                                <v-tab>Cargos</v-tab>
                                <v-tab>Lugares.T</v-tab>
                                <v-tab>Área Trabajo</v-tab>
                                <v-tab>Prof.Salud</v-tab>
                            </v-tabs>

                            <v-tabs-items v-model="tab">
                                <v-tab-item eager>
                                    <EmpleadoRoles
                                        :form="form"
                                        :catalogo="meta.roles"
                                        ref="EmpleadoRoles"
                                        :readonly="readonly"
                                    />
                                </v-tab-item>
                                <v-tab-item eager>
                                    <EmpleadoCargos
                                        :form="form"
                                        :catalogo="meta.cargos"
                                        ref="EmpleadoCargos"
                                        :readonly="readonly"
                                    />
                                </v-tab-item>
                                <v-tab-item eager>
                                    <EmpleadoLugares
                                        :form="form"
                                        :areas="meta.areas"
                                        ref="EmpleadoLugares"
                                        :readonly="readonly"
                                    />
                                </v-tab-item>
                                <v-tab-item eager>
                                    <EmpleadoAreas
                                        :form="form"
                                        :nivelAreas="meta.nivelAreas"
                                        ref="EmpleadoAreas"
                                        :readonly="readonly"
                                    />
                                </v-tab-item>
                                <v-tab-item eager>
                                    <EmpleadoMedico
                                        :form="form"
                                        ref="EmpleadoMedico"
                                        :readonly="readonly"
                                        :colegios="meta.hisColegios"
                                        :departamentos="meta.departamentos"
                                        :especialidades="meta.catalogoEspecialidades"
                                    />
                                </v-tab-item>
                            </v-tabs-items>
                        </v-card>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>

                <v-switch dense
                    color="success"
                    class="ml-3"
                    v-model="form.EsActivo"
                    inset
                    label="Habilitado"
                ></v-switch>

                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action=='create'"
                >Agregar</v-btn>

                <v-btn color="success"
                    @click="onSubmit()"
                    :loading="saving"
                    :disabled="loading"
                    v-if="action=='edit'"
                >Modificar</v-btn>

                <v-btn color="error"
                    @click="onSubmit()"
                    :loading="saving"
                    :disabled="loading"
                    v-if="action=='delete'"
                >Anular</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import EmpleadoRoles from './EmpleadoRoles.vue'
import EmpleadoCargos from './EmpleadoCargos.vue'
import EmpleadoLugares from './EmpleadoLugares.vue'
import EmpleadoAreas from './EmpleadoAreas.vue'
import MedicoEspecialidades from './MedicoEspecialidades.vue'
import EmpleadoMedico from './EmpleadoMedico.vue'

export default {
    components:{
        EmpleadoRoles,
        EmpleadoCargos,
        EmpleadoLugares,
        EmpleadoAreas,
        MedicoEspecialidades,
        EmpleadoMedico,
    },

    data() {
        return {
            tab: 0,
            icon: 'mdi-account',
            title: 'EMPLEADO',
            apiResource: '/common/seguridad/empleados',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdEmpleado: null,
                CodigoPlanilla: null,
                IdTipoDocumento: 1, // DNI
                Dni: null,
                NroDocumento: null,
                ApellidoPaterno: null,
                ApellidoMaterno: null,
                Nombres: null,
                Telefono: null,
                Correo: null,
                FechaNacimiento: null,
                IdTipoEmpleado: null,
                IdCondicionTrabajo: null,
                IdTipoDestacado: null,
                EsActivo: true,

                pais: null,
                IdTipoArea: null, //nuevo
                IdAreaTrabajo: null, //nuevo

                //Usuario:
                Usuario: null,
                Password: null, // web(ClaveVWeb) y descktop(Clave)

                HisCodigoDigitador: null,
                ReniecAutorizado: true,

                Roles: [],
                Cargos: [],
                LugaresTrabajo: [],
                LugaresTrabajoArea: [],
                paises: [],


                EsMedico: false,
                Medico: {
                    IdMedico: null,
                    Colegiatura: null,
                    Rne: null,
                    LoteHis: null,
                    IdColegioHis: null,
                    Egresado: null,
                    Especialidades: [],
                    IdEspecialidad: null,
                },

                Firma: null,
                Imagen: null,
                IdTipoSexo: null,
            }),

            action: null,

            meta: {
                tiposDocumentos: [],
                condicionesTrabajo: [],
                tiposEmpleados: [],
                hisColegios: [],
                tiposDestacados: [],
                roles: [],
                cargos: [],
                areas: [],
                departamentos: [],
                catalogoEspecialidades: [],

                TipoArea: [],
                nivelAreas: [],
                AreaTrabajo: [],
            },
            filteredAreas: [],
            loadingMeta: false,
            loadedMeta: false,

            loadingIdentidad: false,
        }
    },

    mounted() {
        console.log(this.$hasRol('Administrador'), this.$hasRol(1))
    },

    computed: {
        readonly() {
            return !['create', 'edit'].includes(this.action)
        },
    },

    methods: {
        async consultaIdentidad() {
            if( (this.action=='create' || this.action=='edit') && (!this.form.IdTipoDocumento || !this.form.NroDocumento)) return
            try {
                this.loadingIdentidad = true
                const params = {
                    IdTipoDocumento: this.form.IdTipoDocumento,
                    NroDocumento: this.form.NroDocumento,
                }
                const {data} = await this.form.get('/common/seguridad/empleados/consulta/identidad', {params})

                if(!data.success) {
                    if(data.message.includes('Error: 5114')){
                        this.$toast('warning', 'No se encontraron resultados')
                        return
                    }
                    this.$toast('warning', data.message)
                    return
                }

                if(data.success) {
                    this.form.NroDocumento = data.data.NroDocumento
                    this.form.Nombres = data.data.Nombres
                    this.form.ApellidoPaterno = data.data.ApellidoPaterno
                    this.form.ApellidoMaterno = data.data.ApellidoMaterno
                    this.form.FechaNacimiento = data.data.FechaNacimiento

                    this.form.pais = data.data.IdPaisNacimiento

                    this.form.Firma = data.data.Firma
                    this.form.Imagen = data.data.Imagen
                    this.form.IdTipoSexo = data.data.IdTipoSexo

                    if(this.form.IdTipoDocumento==1) this.form.Dni = data.data.NroDocumento

                    // console.log('identidad', data.data)

                    if(this.action=='create'){
                        this.form.Usuario = data.data.NroDocumento
                        this.form.CodigoPlanilla = data.data.NroDocumento
                    }
                }else {
                    this.$toast('warning', data.message)
                }
            } catch (error) {
                console.error(error.messsage)
                this.$toast('error', "Ocurrio un error al consultar los datos")
            } finally {
                this.loadingIdentidad = false
            }
        },

        open({action='create', item=null}){
            this.form.clear()
            this.form.reset()
            this.tab = 0
            this.dialog = true
            this.action = action
            if(!this.loadedMeta) this.getMeta()

            if(action!='create'){
                this.form.EsActivo = false
                this.getItem(item.IdEmpleado)
            }

            this.$nextTick(() => {
                this.$refs.EmpleadoRoles.resetItemForm()
                this.$refs.EmpleadoCargos.resetItemForm()
                this.$refs.EmpleadoLugares.resetItemForm()
                this.$refs.EmpleadoAreas.resetItemForm()
                // this.$refs.EmpleadoRoles.resetItemForm()
            })

        },

        close(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.action = null
        },

        onTipoAreaChange() {
            // Filtrar las áreas según el tipo de área seleccionado
            if (this.form.IdTipoArea) {
                this.filteredAreas = this.meta.AreaTrabajo.filter(area => area.IdTipoArea === this.form.IdTipoArea);
            } else {
                this.filteredAreas = this.meta.AreaTrabajo;  // Si no hay tipo de área, mostrar todas
            }
        },
        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaEmpleadoForm',
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data
                this.filteredAreas = this.meta.AreaTrabajo
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async getItem(id) {
            try {
                this.loading = true
                const {data} = await this.form.get(`${this.apiResource}/${id}`)
                let item = data.data
                if( item.FechaNacimiento ) item.FechaNacimiento = this.$moment(item.FechaNacimiento).format('YYYY-MM-DD')
                this.form.fill(item)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdEmpleado}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Empleado registrado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Empleado actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Empleado eliminado!')
                    this.$emit('submited', {action: this.action, item: this.form.data() })
                }
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style>

</style>
