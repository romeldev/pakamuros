<template>
    <v-dialog v-model="dialog" width="750" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-chip v-if="paciente.EsPediatricoEscala || paciente.EsAdultoEscala"
                    class="ma-2" small color="cyan" text-color="white" >
                    {{ paciente.EsPediatricoEscala ? 'Paciente Pediátrico' : 'Paciente Adulto' }} ({{ paciente.edadEscalaTexto }}) - {{ paciente.ApellidosNombres }}
                    <!-- - {{ paciente.edadEscala }} -->
                </v-chip>
                <v-spacer></v-spacer>
                <v-btn dark fab x-small absolute right color="error" style="right: 20px;top: 16px;" @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <!-- Autocomplete para seleccionar la escala -->
                    <v-col cols="12" sm="12" md="12">
                        <v-autocomplete
                            dense outlined
                            :items="filteredEscalasList"
                            label="Tipo de Escala"
                            v-model="form.IdEscala"
                            hide-details="auto"
                            :error="form.errors.has('IdEscala')"
                            :error-messages="form.errors.get('IdEscala')"
                            :clearable="action =='create'"
                            :readonly="action !='create'"
                            :loading="loading"
                            @change="inicializarSubescalas"
                        ></v-autocomplete>  
                 
              
                    </v-col>

                    <!-- Renderizar subescalas, campos y valores dinámicamente -->
                    <v-col cols="12" v-if="subescalasFiltradas.length > 0">
                        <v-card v-for="subescala in subescalasFiltradas" :key="subescala.IdSubescala" class="mb-4">
                            <v-card-title>
                                {{ subescala.Descripcion }} - Puntaje: {{ puntajesSubescalas[subescala.IdSubescala] || 0 }}
                            </v-card-title>
                            <v-card-text>
                                <!-- Campos de la subescala -->
                                <v-row v-for="campo in camposList[subescala.IdSubescala]" :key="campo.IdCampo">
                                    <v-col cols="12">
                                        <v-autocomplete
                                            dense outlined
                                            :label="campo.Descripcion"
                                            :items="valoresCampoList[campo.IdCampo] || []"
                                            :clearable="clearable"
                                            :readonly="readonly"
                                            v-model="form.Subescalas[subescala.IdSubescala]?.Campos[campo.IdCampo]"
                                            hide-details="auto"
                                            :error="invalidFields[subescala.IdSubescala] && invalidFields[subescala.IdSubescala][campo.IdCampo]"
                                            :error-messages="invalidFields[subescala.IdSubescala] && invalidFields[subescala.IdSubescala][campo.IdCampo] ? 'Este campo es obligatorio' : ''"
                                        ></v-autocomplete>
                                    </v-col>
                                </v-row>

                                <!-- Comentario para la subescala
                                            :error="form.errors.has(`Subescalas.${subescala.IdSubescala}.Campos`)"
                                            :error-messages="form.errors.get(`Subescalas.${subescala.IdSubescala}.Campos`)"-->
                                <v-row>
                                    <v-col>
                                        <v-text-field
                                            v-model="form.Subescalas[subescala.IdSubescala].Comentario"
                                            label="Comentario"
                                            outlined dense hide-details
                                            :clearable="clearable"
                                            :readonly="readonly"
                                            :error="form.errors.has(`Subescalas.${subescala.IdSubescala}.Comentario`)"
                                            :error-messages="form.errors.get(`Subescalas.${subescala.IdSubescala}.Comentario`)"
                                        ></v-text-field>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <!-- <label> - {{ paciente.edadEscalaTexto }}</label> -->
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="onSubmit()" v-if="action == 'create'" :loading="saving" :disabled="loadingForm">Crear</v-btn>
                <v-btn color="success" @click="onSubmit()" v-if="action == 'edit'" :loading="saving" :disabled="loadingForm">Actualizar</v-btn>
                <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="saving" :disabled="loadingForm">Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState, mapActions } from 'vuex';

export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
    },
    data() {
        return {
            icon: 'mdi-ruler',
            title: 'ESCALAS',
            dialog: false,
            invalidFields: {},
            saving: false,
            loading: false,
            apiResource: '/enfermeria/escaladetalle',
            action: null,
            loadingForm: false,
            form: new Form({
                IdEscalaAtencion: null,
                IdEscala: null,
                IdAtencion: this.IdAtencion || null,
                IdUsuario: null,
                Subescalas: {}, // Subescalas con campos y valores seleccionados
            }),
        };
    },
    computed: {
        ...mapState('repo/escalas', [
            'escalasList', // Lista de escalas desde Vuex
            'subescalasList', // Lista de subescalas desde Vuex
            'camposList', // Lista de campos desde Vuex
            'valoresCampoList', // Lista de valores desde Vuex
        ]),
        filteredEscalasList() {
            // Si la edad es menos de 3 DIAS, solo se muestra aldrete, steward, Apgar, silverman, capurro y ramsay
            if (Number(this.paciente.EdadEnDias) < 3) {
                return this.escalasList.filter(escala => [3, 6, 7, 8, 9, 12].includes(escala.Id));
            }
            // Si la edad es menos de 3 DIAS, solo se muestra aldrete, steward, silverman y ramsay
            if (Number(this.paciente.EdadEnDias) > 2 && Number(this.paciente.EdadEnDias) <= 28) {
                return this.escalasList.filter(escala => [3, 6, 8, 12].includes(escala.Id));
            }
            // Si la edad es mas de 28 dias y menos de 2 años, solo se muestra caidas & upp, aldrete, steward, ramsay y flebitis (maddox)
            if (Number(this.paciente.EdadEnDias) >= 29 && Number(this.paciente.EdadEnSemanas) < 28) {
                return this.escalasList.filter(escala => [1, 2, 3, 6, 12, 15].includes(escala.Id));
                // en el medio se agrega escala de PIPP. DE 28 DIAS A 28 SEMANAS, LUEGO DE SE 28 SEMANAS A 40 SEMANAS}
                //LUEGO DE 40 SEMANAS A 2 AÑOS EL ANTERIOR
            }
            // Si la edad es mas de 28 dias y menos de 2 años, solo se muestra caidas & upp, aldrete, steward, ramsay y flebitis (maddox)
            if (Number(this.paciente.EdadEnSemanas) >= 28 && Number(this.paciente.EdadEnSemanas) <= 40) {
                return this.escalasList.filter(escala => [1, 2, 3, 6, 12, 15, 17].includes(escala.Id));
            }
            // Si la edad es mas de 28 dias y menos de 2 años, solo se muestra caidas & upp, aldrete, steward, ramsay y flebitis (maddox)
            if (Number(this.paciente.EdadEnSemanas) > 40 && Number(this.paciente.edadEscala) < 2) {
                return this.escalasList.filter(escala => [1, 2, 3, 6, 12, 15].includes(escala.Id));
            }
            // Si la edad es mas de 2 años, solo se muestra caidas & upp, aldrete, steward, bromage, ramsay y flebitis (maddox)
            if (Number(this.paciente.edadEscala) >= 2 && Number(this.paciente.edadEscala) < 6) {
                return this.escalasList.filter(escala => [1, 2, 3, 6, 11, 12, 15].includes(escala.Id));
            }
            // Si la edad es mas de 2 años, solo se muestra caidas & upp, aldrete, steward, bromage, ramsay, eva y flebitis (maddox)
            if (Number(this.paciente.edadEscala) >= 6 && Number(this.paciente.edadEscala) < 15) {
                return this.escalasList.filter(escala => [1, 2, 3, 6, 11, 12, 14, 15].includes(escala.Id));
            }
            // Si la edad es mas de 2 años, solo se muestra caidas & upp, aldrete, steward, bromage, ramsay, eva y flebitis (maddox)
            if (Number(this.paciente.edadEscala) >= 15) {
                return this.escalasList.filter(escala => [1, 2, 3, 4, 5, 6, 10, 11, 12, 13, 14, 15, 16, 18, 19, 20, 21, 22, 23].includes(escala.Id));
            }12
            // Si la edad es menor que 3 DIAS, devolvemos toda la lista
            // return this.escalasList;
        },
        // Filtrar subescalas por la escala seleccionada
        subescalasFiltradas() {
            if (!this.form.IdEscala) return [];

            let subescalas = this.subescalasList.filter(subescala => subescala.IdEscala === this.form.IdEscala);

            // Si el paciente es adulto y la escala seleccionada es 1, mostrar solo subescalas 1 y 2
            if (this.paciente.edadEscala >= 15 && this.form.IdEscala === 1) {
                subescalas = subescalas.filter(subescala => [1].includes(subescala.IdSubescala));
            }
            if (this.paciente.edadEscala >= 15 && this.form.IdEscala === 2) {
                subescalas = subescalas.filter(subescala => [2].includes(subescala.IdSubescala));
            }

            if (this.paciente.edadEscala < 15 && this.form.IdEscala === 1) {
                subescalas = subescalas.filter(subescala => [3].includes(subescala.IdSubescala));
            }
            if (this.paciente.edadEscala < 15 && this.form.IdEscala === 2) {
                subescalas = subescalas.filter(subescala => [4].includes(subescala.IdSubescala));
            }
            // Si el paciente es pediatrico y la escala seleccionada es 1, mostrar solo subescalas 3 y 4
            // if (this.paciente.EdadEnDias >= 29 && this.paciente.edadEscala < 15 && this.form.IdEscala === 1) {
            //     subescalas = subescalas.filter(subescala => [3, 4].includes(subescala.IdSubescala));
            // }

            return subescalas;
        },
        paciente() {
            console.log("Atencionform--->",this.Atencion)
             return this.Atencion.paciente || this.Atencion.Paciente ;
            //return this.Atencion.Paciente;
        },
        readonly() {
            return ['delete', 'show'].includes(this.action);
        },
        clearable() {
            return ['create', 'edit'].includes(this.action);
        },
        puntajesSubescalas() {
            let Puntaje = {};

            // Calcular el puntaje por edad
            let edad = Number(this.paciente.edadEscala) || 0;
            let edadPuntaje = 0;
            if (edad < 3) {
                edadPuntaje = 4;
            } else if (edad >= 3 && edad < 7) {
                edadPuntaje = 3;
            } else if (edad >= 7 && edad < 13) {
                edadPuntaje = 2;
            } else if (edad >= 13) {
                edadPuntaje = 1;
            }

            // Calcular el puntaje por género
            const genero = this.paciente.sexoEscala;
            let generoPuntaje = 0;
            if (genero === 'Hombre') {
                generoPuntaje = 2;
            } else if (genero === 'Mujer') {
                generoPuntaje = 1;
            }

            // Iteramos sobre cada subescala
            for (const idSubescala in this.form.Subescalas) {
                const subescala = this.form.Subescalas[idSubescala];

                if (!subescala.Campos) continue;

                let total = 0;

                // Iteramos sobre los campos de la subescala
                for (const idCampo in subescala.Campos) {
                    const idValorCampoSeleccionado = subescala.Campos[idCampo];

                    if (!idValorCampoSeleccionado) continue;

                    // Buscar el objeto dentro de valoresCampoList
                    const valores = this.valoresCampoList[idCampo] || [];
                    const seleccionado = valores.find(v => v.IdValorCampo === idValorCampoSeleccionado);

                    if (seleccionado) {
                        total += seleccionado.Valor;
                    }
                }

                // Si la subescala es 3, sumamos los puntajes de género y edad Humpty Dumpty
                if (parseInt(subescala.IdSubescala) === 3) {
                    total += generoPuntaje + edadPuntaje;
                }

                // Si la subescala es 11, sumamos los puntajes con 204 y se divide Capurro
                if (parseInt(subescala.IdSubescala) === 11) {
                    total = parseFloat(((total + 204) / 7).toFixed(0));
                }

                // Guardamos el puntaje de la subescala
                Puntaje[idSubescala] = total;

                // **Aquí actualizamos el puntaje dentro del form**
                this.$set(this.form.Subescalas[idSubescala], 'Puntaje', total);
            }

            return Puntaje;
        }
    },

    methods: {
        ...mapActions('repo/escalas', [
            'getEscalas', // Acción para cargar las escalas
        ]),
        validateAllFields() {
            this.invalidFields = {}; // Reiniciar el estado de campos inválidos
            const missingFields = [];

            for (const subescala of this.subescalasFiltradas) {
                const subescalaId = subescala.IdSubescala;
                this.invalidFields[subescalaId] = {}; // Inicializar el objeto para la subescala

                for (const campo of this.camposList[subescalaId]) {
                    const campoId = campo.IdCampo;
                    if (!this.form.Subescalas[subescalaId]?.Campos[campoId]) {
                        // Marcar el campo como inválido
                        this.invalidFields[subescalaId][campoId] = true;

                        // Obtener el nombre del campo para el mensaje de error
                        const campoName = campo.Descripcion || `Campo ${campoId}`;
                        missingFields.push(`Subescala ${subescalaId}, ${campoName}`);
                    } else {
                        // Marcar el campo como válido
                        this.invalidFields[subescalaId][campoId] = false;
                    }
                }
            }

            return missingFields.length === 0 ? true : missingFields;
        },
        inicializarSubescalas() {

            this.form.Subescalas = {};

            this.subescalasFiltradas.forEach(subescala => {
                if (!this.form.Subescalas[subescala.IdSubescala]) {
                    this.$set(this.form.Subescalas, subescala.IdSubescala, {
                        IdSubescala: subescala.IdSubescala, // Incluir el ID de la subescala
                        Comentario: '', // Inicializa el comentario
                        Campos: {},     // Inicializa los campos
                        Puntaje: 0,     // Inicializa el puntaje
                    });
                }
            });
        },
        async open({ action = "create", item = null }) {
            this.form.clear();
            this.form.reset();
            this.dialog = true;
            this.action = action;

            // Cargar las escalas si no están cargadas
            await this.getEscalas();

            if (action !== 'create') {
                this.loading = true;

                // Copiar el item para evitar mutaciones no deseadas
                const itemTemp = JSON.parse(JSON.stringify(item));

                // Verificar la estructura de itemTemp.escalaDetalles
                console.log('Datos de itemTemp.escalaDetalles:', itemTemp.escalaDetalles);

                // Llenar el formulario con los datos del registro
                this.form.fill(itemTemp);

                // Inicializar las subescalas
                this.inicializarSubescalas();

                // Transformar y asignar los valores de los campos desde el registro
                if (itemTemp.escalaDetalles) {
                    itemTemp.escalaDetalles.forEach(detalle => {
                        const subescalaId = detalle.IdSubescala;

                        if (this.form.Subescalas[subescalaId]) {
                            // Asignar el comentario (usando this.$set para reactividad)
                            this.$set(this.form.Subescalas[subescalaId], 'Comentario', detalle.Comentario);

                            // Asignar los valores de los campos (usando this.$set para reactividad)
                            if (detalle.camposDetalle) {
                                detalle.camposDetalle.forEach(campoDetalle => {
                                    this.$set(this.form.Subescalas[subescalaId].Campos, campoDetalle.IdCampo, campoDetalle.IdValorCampo);
                                });
                            }
                        }
                    });
                }

                // Verificar la estructura de form.Subescalas después de la asignación
                console.log('Datos de form.Subescalas después de la asignación:', this.form.Subescalas);

                // Forzar la actualización del formulario
                this.$nextTick(() => {
                    this.loading = false;
                });
            }
        },
        closeForm() {
            this.form.clear();
            this.form.reset();
            this.action = null;
            this.dialog = false;
        },
        async onSubmit() {
            try {
                this.saving = true;

                // Validar que todos los campos dinámicos estén seleccionados
                const allFieldsSelected = this.validateAllFields();
                if (Array.isArray(allFieldsSelected)) {
                    this.$toast("error", `Faltan los siguientes campos: ${allFieldsSelected.join(", ")}`);
                    return; // Detener el envío si falta algún campo
                }
                // Enviar los datos al backend
                const method = this.action === 'edit' ? 'PUT' : (this.action === 'delete' ? 'DELETE' : 'POST');
                const url = method === 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdEscalaAtencion}`;
                const { data } = await this.form.submit(method, url);

                // Mostrar mensaje de éxito
                if (this.action === "create") {
                    this.$toast("success", "Escala Registrada!");
                } else if (this.action === "edit") {
                    this.$toast("success", "Escala Actualizada!");
                } else if (this.action === "delete") {
                    this.$toast("info", "Escala Eliminada!");
                }

                // Emitir evento para actualizar la lista
                this.$emit("submited", {
                    action: this.action,
                    item: data.data,
                    index: this.index,
                });

                // Cerrar el formulario
                this.closeForm();
            } catch (error) {
                if (error.response && error.response.status !== 422) {
                    this.$toast("error", error.message);
                }
            } finally {
                this.saving = false;
            }
        },
    },
    mounted() {
        // Si `IdAtencion` cambia en el futuro, puedes actualizar el formulario
        if (this.IdAtencion) {
            this.form.IdAtencion = this.IdAtencion;
        }
        if (this.form.IdEscala) {
            this.inicializarSubescalas(); // Inicializa las subescalas cuando ya hay un IdEscala
        }
    },
    watch: {
        // 'form.IdEscala'(newVal) {
        //     if (newVal) {
        //         this.inicializarSubescalas(); // Re-inicializa las subescalas si cambia el IdEscala
        //     }
        // },
    }
};
</script>

<style scoped>

</style>
