<template>
    <v-dialog v-model="dialog" width="960" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>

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
                                            :readonly="readonly || identidadConsultada"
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
                                            :clearable="clearable"
                                            @keyup.enter="consultaIdentidad()"
                                            :loading="loadingIdentidad"
                                            :append-icon="action=='create' || action=='edit'? 'mdi-magnify': null"
                                            @keypress="onlyNumber($event)"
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
                                            :readonly="readonly || identidadConsultada"
                                            :clearable="clearable"
                                            @keypress="onlyNumber($event)"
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
                                            :readonly="readonly || identidadConsultada"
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
                                            :readonly="readonly || identidadConsultada"
                                            :clearable="clearable"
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
                                            :readonly="readonly || identidadConsultada"
                                            :clearable="clearable"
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
                                            :readonly="readonly || identidadConsultada"
                                            :clearable="clearable"
                                        ></v-text-field>
                                    </v-col>
                                </v-row>
                            </v-col>
                        </v-row>
                    </v-col>

                    <v-col cols="12" sm="6" md="3">
                        <v-autocomplete dense outlined
                            label="Pais"
                            :items="meta.paises"
                            v-model="form.pais"
                            hide-details="auto"
                            :error="form.errors.has('pais')"
                            :error-messages="form.errors.get('pais')"
                            :readonly="readonly || identidadConsultada"
                            :clearable="clearable"
                        ></v-autocomplete>
                    </v-col>
                    <!-- Correo -->
                    <v-col cols="12" sm="6" md="5">
                        <v-text-field dense outlined
                            label="Correo"
                            v-model="form.Correo"
                            hide-details="auto"
                            :error="form.errors.has('Correo')"
                            :error-messages="form.errors.get('Correo')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>

                    <!-- Telefono -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense outlined
                            label="Teléfono"
                            v-model="form.Telefono"
                            hide-details="auto"
                            :error="form.errors.has('Telefono')"
                            :error-messages="form.errors.get('Telefono')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- IdTipoSexo -->
                    <v-col cols="12" sm="6" md="4">
                        <v-autocomplete dense outlined
                            :items="meta.tiposSexo"
                            label="Sexo"
                            v-model="form.IdTipoSexo"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoSexo')"
                            :error-messages="form.errors.get('IdTipoSexo')"
                            :readonly="readonly || identidadConsultada"
                            :clearable="clearable"
                        ></v-autocomplete>
                    </v-col>
                    <!-- FechaNacimiento -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense outlined
                            type="date"
                            label="F. Nacimiento"
                            v-model="form.FechaNacimiento"
                            hide-details="auto"
                            :error="form.errors.has('FechaNacimiento')"
                            :error-messages="form.errors.get('FechaNacimiento')"
                            :readonly="readonly || identidadConsultada"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- IdTipoEmpleado -->
                    <v-col cols="12" sm="6" md="4">
                        <v-autocomplete dense outlined
                            :items="meta.tiposEmpleados"
                            label="Tipo empleado"
                            v-model="form.IdTipoEmpleado"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoEmpleado')"
                            :error-messages="form.errors.get('IdTipoEmpleado')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-autocomplete>
                    </v-col>
                    <!-- IdTipoDestacado -->
                    <v-col cols="12" sm="6" md="4">
                        <v-select dense outlined
                            :items="meta.tiposDestacados"
                            label="Tipo destacado"
                            v-model="form.IdTipoDestacado"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoDestacado')"
                            :error-messages="form.errors.get('IdTipoDestacado')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-select>
                    </v-col>
                    <!-- regimen -->
                    <v-col cols="12" sm="6" md="4">
                        <v-autocomplete dense outlined
                            label="Regimen Laboral"
                            :items="meta.RegimenLaboral"
                            v-model="form.IdRegimenLaboral"
                            hide-details="auto"
                            :error="form.errors.has('IdRegimenLaboral')"
                            :error-messages="form.errors.get('IdRegimenLaboral')"
                            :readonly="readonly"
                            :clearable="clearable"
                            @change="onTipoRegimenChange"
                        ></v-autocomplete>
                    </v-col>
                    <!-- IdCondicionTrabajo -->
                    <v-col cols="12" sm="6" md="4">
                        <v-select dense outlined
                            :items="filteredCondiciones"
                            label="Condición Laboral"
                            v-model="form.IdCondicionTrabajo"
                            hide-details="auto"
                            :error="form.errors.has('IdCondicionTrabajo')"
                            :error-messages="form.errors.get('IdCondicionTrabajo')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-select>
                    </v-col>
                    <!-- Usuario -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense outlined
                            label="Usuario"
                            v-model="form.Usuario"
                            hide-details="auto"
                            :error="form.errors.has('Usuario')"
                            :error-messages="form.errors.get('Usuario')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- Password -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field
                            dense
                            outlined
                            label="Contraseña"
                            v-model="form.Password"
                            :type="showPassword ? 'text' : 'password'"
                            :append-icon="showPassword ? 'mdi-eye-off' : 'mdi-eye'"
                            @click:append="showPassword = !showPassword"
                            hide-details="auto"
                            :error="form.errors.has('Password')"
                            :error-messages="form.errors.get('Password')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="auto" class="d-flex justify-center align-center">
                        <span class="mr-2">¿Es Prof. de la Salud?</span>
                        <v-radio-group
                            v-model="form.EsMedico"
                            :error="form.errors.has('EsMedico')"
                            :error-messages="form.errors.get('EsMedico')"
                            :readonly="readonly"
                            :disabled="form.Medico.IdMedico ? true : false"
                            row dense hide-details="auto"
                            class="custom-checkbox mt-n1"
                        >
                            <v-radio label="Sí" :value="true" ></v-radio>
                            <v-radio class="ml-n2" label="No" :value="false" ></v-radio>
                        </v-radio-group>
                    </v-col>

                    <v-col cols="12">
                        <v-card flat>
                            <v-tabs v-model="tab"
                                fixed-tabs
                                background-color="#0c3d5b"
                                dark
                            >
                                <v-tab>Roles</v-tab>
                                <v-tab>Cargos</v-tab>
                                <v-tab>Lugares. T</v-tab>
                                <v-tab v-if="form.EsMedico == true">Prof. de la Salud</v-tab>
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
                                <v-tab-item eager v-if="form.EsMedico == true">
                                    <EmpleadoMedico
                                        :form="form"
                                        ref="EmpleadoMedico"
                                        :readonly="readonly"
                                        :clearable="clearable"
                                        :colegios="meta.hisColegios"
                                        :departamentos="meta.departamentos"
                                        :especialidades="meta.catalogoEspecialidades"
                                        :show-switch="false"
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
                    inset :readonly="action !='edit'"
                    label="Habilitado"
                ></v-switch>

                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action=='create'"
                >Crear</v-btn>

                <v-btn color="success"
                    @click="onSubmit()"
                    :loading="saving"
                    :disabled="loading"
                    v-if="action=='edit'"
                >Actualizar</v-btn>

                <v-btn color="error"
                    @click="onSubmit()"
                    :loading="saving"
                    :disabled="loading"
                    v-if="action=='delete'"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import EmpleadoRoles from './EmpleadoRoles.vue'
import EmpleadoCargos from './EmpleadoCargos.vue'
import EmpleadoLugares from './EmpleadoLugares.vue'
import MedicoEspecialidades from './MedicoEspecialidades.vue'
import EmpleadoMedico from './EmpleadoMedico.vue'

export default {
    components:{
        EmpleadoRoles,
        EmpleadoCargos,
        EmpleadoLugares,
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
            showPassword: false, // Inicialmente oculta
            identidadConsultada: false,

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
                IdRegimenLaboral: null,
                IdCondicionTrabajo: null,
                IdTipoDestacado: null,
                EsActivo: true,
                pais: null,

                //Usuario:
                Usuario: null,
                Password: null, // web(ClaveVWeb) y descktop(Clave)

                HisCodigoDigitador: null,
                ReniecAutorizado: true,

                Roles: [],
                Cargos: [],
                LugaresTrabajo: [],
                paises: [],


                EsMedico: null,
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
                RegimenLaboral: [],
                CondicionLaboral: [],
                tiposEmpleados: [],
                hisColegios: [],
                tiposDestacados: [],
                roles: [],
                cargos: [],
                areas: [],
                departamentos: [],
                catalogoEspecialidades: [],
            },
            filteredCondiciones: [],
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
        clearable() {
            return ['create', 'edit'].includes(this.action) && !this.identidadConsultada
        },
    },

    methods: {
        onlyNumber(event) {
            const charCode = event.which ? event.which : event.keyCode;
            if (charCode < 48 || charCode > 57) {
            event.preventDefault(); // Evita la entrada si no es un número (0-9)
            }
        },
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
                        this.identidadConsultada = false;
                        return
                    }
                    this.$toast('warning', data.message)
                    this.identidadConsultada = false;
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
                    this.identidadConsultada = true;
                }else {
                    this.$toast('warning', data.message)
                }
            } catch (error) {
                console.error(error.messsage)
                this.$toast('error', "Ocurrio un error al consultar los datos")
                this.identidadConsultada = false;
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
                // this.$refs.EmpleadoRoles.resetItemForm()
            })

        },

        close(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.action = null
        },

        onTipoRegimenChange() {
            this.form.IdCondicionTrabajo = null;
            // Filtrar las áreas según el tipo de área seleccionado
            if (this.form.IdRegimenLaboral) {
                this.filteredCondiciones = this.meta.CondicionLaboral.filter(area => area.IdRegimenLaboral === this.form.IdRegimenLaboral);
            } else {
                this.filteredCondiciones = this.meta.CondicionLaboral;  // Si no hay tipo de área, mostrar todas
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
                this.filteredCondiciones = this.meta.CondicionLaboral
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

                // Validar que IdCondicionTrabajo no sea null o vacío
                // if (!this.form.IdCondicionTrabajo) {
                //     this.$toast('error', 'Debes seleccionar una Condición Laboral.');
                //     this.saving = false;
                //     return;
                // }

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
        },
    //     watch: {
    //     // Este watch detecta cambios en el régimen y automáticamente filtra las condiciones
    //     'form.IdRegimenLaboral'(newValue) {
    //     this.onTipoRegimenChange();
    //     },
    // },
    }
}
</script>

<style scoped>
  .custom-checkbox >>> .v-label {
      margin-bottom: 0 !important;
  }
</style>
