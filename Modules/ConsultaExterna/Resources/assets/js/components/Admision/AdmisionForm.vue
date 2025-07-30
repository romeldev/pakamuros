<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined :loading="loading">
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()" tabindex="-1">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- PACIENTE -->
                    <v-col cols="12" sm="12" md="6">
                        <InfoPaciente
                            :ce="true"
                            ref="InfoPaciente"
                            :loading="loading"
                            :Paciente="form.Paciente"
                            @change="setPaciente($event)"
                            @remove="removePaciente()"
                        />
                        <error-message class="ml-2" :message="this.form.errors.get('Paciente.IdPaciente')"></error-message>
                    </v-col>
                    <!-- PACIENTE -->
                    <v-col cols="12" sm="12" md="6">
                        <AdmisionHistorial
                            ref="AdmisionHistorial"
                            :items="historial"
                            :loading="loadingHistorial"
                            @click:search="getHistorial(form.Paciente.IdPaciente)"
                        />
                    </v-col>
                    <!-- CITA -->
                    <v-col cols="12" sm="12" md="6">
                        <v-row>
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2 justify-space-between">
                                        <b>CITA</b>
                                        <div>
                                            <!-- Botón que muestra el valor de Cuenta -->

                                            <v-btn outlined rounded x-small class="font-weight-bold" style="border-color: rgb(51, 157, 191); color: rgb(51, 157, 191); font-size: 12px" v-if="action !== 'create'">
                                                CUENTA:
                                                <span  >{{ form.IdCuenta }}</span>
                                            </v-btn>



                                            <!-- Botón que muestra el valor de Orden de pago -->
                                            <v-btn outlined rounded x-small class="font-weight-bold" style="border-color: rgb(51, 157, 191); color: rgb(51, 157, 191); font-size: 12px" v-if="action !== 'create'">
                                                O.P:
                                                <span>{{ form.IdOrdenPago }}</span>

                                            </v-btn>
                                        </div>
                                    </v-card-subtitle>
                                    <v-divider class="my-0"></v-divider>
                                    <v-card-text>
                                        <v-row>
                                            <!-- IdTipoServicio -->
                                            <v-col cols="12" sm="6" md="12">
                                                <v-select dense outlined
                                                    :items="meta.tiposServicios"
                                                    label="Tipo de servicio"
                                                    v-model="form.IdTipoServicio"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoServicio')"
                                                    :error-messages="form.errors.get('IdTipoServicio')"
                                                    disabled
                                                ></v-select>
                                            </v-col>
                                            <!-- IdOrigenAtencion -->
                                            <v-col cols="12" sm="6" md="12">
                                                <v-select dense outlined
                                                    :items="meta.origenesAtencion"
                                                    label="Origen de atención"
                                                    v-model="form.IdOrigenAtencion"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdOrigenAtencion')"
                                                    :error-messages="form.errors.get('IdOrigenAtencion')"
                                                    disabled
                                                ></v-select>
                                            </v-col>
                                            <!-- IdEspecialidad -->
                                            <v-col cols="12" sm="6" md="12">
                                                <v-select dense outlined
                                                    :items="meta.especialidades"
                                                    label="Servicio"
                                                    v-model="form.IdEspecialidad"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdEspecialidad')"
                                                    :error-messages="form.errors.get('IdEspecialidad')"
                                                    disabled
                                                ></v-select>
                                            </v-col>
                                            <!-- IdServicioIngreso -->
                                            <v-col cols="12" sm="6" md="12">
                                                <v-select dense outlined
                                                    :items="meta.servicios"
                                                    label="Consultorio"
                                                    v-model="form.IdServicioIngreso"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdServicioIngreso')"
                                                    :error-messages="form.errors.get('IdServicioIngreso')"
                                                    disabled
                                                ></v-select>
                                            </v-col>
                                            <!-- IdMedicoIngreso -->
                                            <v-col cols="12" sm="6" md="12">
                                                <v-autocomplete dense outlined
                                                    :items="meta.medicos"
                                                    label="Profesional de la salud"
                                                    v-model="form.IdMedicoIngreso"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdMedicoIngreso')"
                                                    :error-messages="form.errors.get('IdMedicoIngreso')"
                                                    disabled
                                                ></v-autocomplete>
                                            </v-col>
                                            <!-- FechaIngreso -->
                                            <v-col cols="6" sm="6">
                                                <v-text-field dense outlined
                                                    type="date"
                                                    label="Fecha"
                                                    v-model="form.FechaIngreso"
                                                    hide-details="auto"
                                                    :error="form.errors.has('FechaIngreso')"
                                                    :error-messages="form.errors.get('FechaIngreso')"
                                                    disabled
                                                ></v-text-field>
                                            </v-col>
                                            <!-- HoraInicio -->
                                            <v-col cols="6" sm="6">
                                                <v-text-field dense outlined
                                                    type="time"
                                                    label="Hora Inicio"
                                                    v-model="form.HoraInicio"
                                                    hide-details="auto"
                                                    :error="form.errors.has('HoraInicio')"
                                                    :error-messages="form.errors.get('HoraInicio')"
                                                    disabled
                                                ></v-text-field>
                                            </v-col>
                                            <!-- HoraFin -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    type="time"
                                                    label="Hora Fin"
                                                    v-model="form.HoraFin"
                                                    hide-details="auto"
                                                    :error="form.errors.has('HoraFin')"
                                                    :error-messages="form.errors.get('HoraFin')"
                                                    disabled
                                                ></v-text-field>
                                            </v-col>
                                            <!-- IdProductoCita -->
                                            <v-col cols="12">
                                                <v-select dense outlined
                                                    :items="_tiposConsulta"
                                                    label="Tipo de consulta"
                                                    v-model="form.IdProductoCita"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdProductoCita')"
                                                    :error-messages="form.errors.get('IdProductoCita')"
                                                    disabled
                                                ></v-select>
                                            </v-col>
                                            
                                            <!-- Edad -->
                                            <!--v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    label="Edad"
                                                    v-model="form.Edad"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Edad')"
                                                    :error-messages="form.errors.get('Edad')"
                                                ></v-text-field>
                                            </v-col-->
                                            <!-- IdTipoEdad -->
                                            <!--v-col cols="12" sm="6">
                                                <v-select dense outlined
                                                    :items="meta.tiposEdad"
                                                    label="Tipo de edad"
                                                    v-model="form.IdTipoEdad"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoEdad')"
                                                    :error-messages="form.errors.get('IdTipoEdad')"
                                                ></v-select>
                                            </v-col-->
                                        </v-row>
                                    </v-card-text>
                              
                                </v-card>
                                
                            </v-col>
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        <b>TIPO ATENCIÓN</b>
                                    </v-card-subtitle>
                                    <v-divider class="my-0"></v-divider>
                                    <v-card-text class="pt-0">
                                        <v-row class="align-center">
                                            <v-col md="6">
                                                <v-radio-group class="mt-2 custom-label"
                                                    outlined
                                                    hide-details="auto"
                                                    v-model="form.IntraExtraMural"
                                                    column
                                                    :error="form.errors.has('IntraExtraMural')"
                                                    :error-messages="form.errors.get('IntraExtraMural')"
                                                    >
                                                    <v-radio
                                                        label="Intra mural"
                                                        value="I"
                                                        :disabled="action !='create'"
                                                    ></v-radio>
                                                    <v-radio
                                                        label="Extra mural"
                                                        value="E"
                                                        :disabled="action !='create'"
                                                    ></v-radio>
                                                </v-radio-group>

                                            </v-col>
                                            <v-col md="4">
                                                <v-checkbox dense
                                                    v-if="form.IntraExtraMural == 'I'"
                                                    class="custom-label"
                                                    outlined
                                                    hide-details="auto"
                                                    v-model="form.Interconsulta"
                                                    label="Interconsulta"
                                                    :disabled="action !='create'"
                                                    color="indigo"
                                                ></v-checkbox>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>

                        </v-row>

                    </v-col>

                    <!-- FINANCIAMIENTO y REFERENCIA -->
                    <v-col cols="12" sm="12" md="6">
                        <v-row>
                            <!-- FINANCIAMIENTO   @click:accept="handleConsultaFiliacion"-->
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        <b>FINANCIAMIENTO</b>

                                        <v-spacer></v-spacer>
                                        <div 
                                        :style="{ pointerEvents: action !== 'create' ? 'none' : 'auto', opacity: action !== 'create' ? 0.5 : 1 }">
                                        <ConsultaFiliacionSis class="font-weight-bold" style="border-color: rgb(51, 157, 191); color: rgb(51, 157, 191); font-size: 12px"
                                            ref="ConsultaFiliacion"
                                            @click:accept="handleConsultaFiliacion"
                                            show-open-btn
                                            :disabled="action !='create'"
                                           
                                        />
                                    </div>
                                    </v-card-subtitle>
                                    <v-divider class="my-0"></v-divider>
                                    <v-card-text>
                                        <v-row>
                                            <!-- IdFuenteFinanciamiento -->
                                            <v-col cols="6">
                                                <v-select dense outlined
                                                    :items="meta.fuentesFinanciamiento"
                                                    label="Fuente de financiamiento"
                                                    v-model="form.IdFuenteFinanciamiento"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdFuenteFinanciamiento')"
                                                    :error-messages="form.errors.get('IdFuenteFinanciamiento')"
                                                    @change="() => {
                                                        form.IdTipoFinanciamiento = null
                                                        form.Filiacion.IdSiaSis = null
                                                        form.Filiacion.CodigoAsegurado = null
                                                    }"
                                                     :disabled="action !='create'"
                                                ></v-select>
                                            </v-col>
                                            <!-- IdTipoFinanciamiento -->
                                            <v-col cols="6">
                                                <v-select dense outlined
                                                    :items="_tiposFinanciamiento"
                                                    label="Tipo de financiamiento"
                                                    v-model="form.IdTipoFinanciamiento"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoFinanciamiento')"
                                                    :error-messages="form.errors.get('IdTipoFinanciamiento')"
                                                     :disabled="action !='create'"
                                                ></v-select>
                                            </v-col>
                                            <v-col cols="12" v-if="form.IdFuenteFinanciamiento===3">
                                                <InfoFiliacion :info="form.Filiacion" />

                                                <span class="text-caption red--text pl-3"
                                                    v-if="form.errors.has('Filiacion.FechaCaducidad')"
                                                    v-html="form.errors.get('Filiacion.FechaCaducidad')"
                                                ></span>
                                                <span class="text-caption red--text pl-3"
                                                    v-if="form.errors.has('Filiacion.IdSiaSis')"
                                                    v-html="form.errors.get('Filiacion.IdSiaSis')"
                                                ></span>
                                            </v-col>
                                            <!-- <v-col cols="12" sm="6" v-if="action !== 'create'">
                                                <v-text-field dense outlined
                                                    label="Cuenta"
                                                    v-model="form.IdCuenta"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdCuenta')"
                                                    :error-messages="form.errors.get('IdCuenta')"
                                                    disabled
                                                ></v-text-field>
                                            </v-col>
                                            <v-col cols="12" sm="6" v-if="action !== 'create'">
                                                <v-text-field dense outlined
                                                    label="Orden de pago"
                                                    v-model="form.IdOrdenPago"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdOrdenPago')"
                                                    :error-messages="form.errors.get('IdOrdenPago')"
                                                    show-open-btn
                                                    disabled
                                                ></v-text-field>
                                            </v-col> -->

                                            <!-- IdCuenta -->
                                            <!--v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    label="Cuenta"
                                                    v-model="form.IdCuenta"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdCuenta')"
                                                    :error-messages="form.errors.get('IdCuenta')"
                                                    disabled
                                                ></v-text-field>
                                            </v-col-->
                                            <!-- IdOrdenPago -->
                                            <!--v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    label="Orden de pago"
                                                    v-model="form.IdOrdenPago"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdOrdenPago')"
                                                    :error-messages="form.errors.get('IdOrdenPago')"
                                                    disabled
                                                ></v-text-field>
                                            </v-col-->
                                            <!-- NroExpediente -->
                                            <!--v-col cols="12">
                                                <v-text-field dense outlined
                                                    label="N° Expediente (Casos Especiales)"
                                                    v-model="form.NroExpediente"
                                                    hide-details="auto"
                                                    :error="form.errors.has('NroExpediente')"
                                                    :error-messages="form.errors.get('NroExpediente')"

                                                    ></v-text-field>
                                            </v-col-->
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                            <!-- REFERENCIA -->
                            <v-col cols="12" v-if="esReferencia">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        <b>REFERENCIA</b>

                                        <v-spacer></v-spacer>
                                        <v-btn color="#339DBF" x-small rounded outlined
                                            @click="openBuscarReferencia()"
                                            v-if="form.IdTipoReferenciaOrigen==1 && action=='create' && !tieneIdReferencia"
                                        >
                                            <v-icon small>mdi-magnify</v-icon>REFCON
                                        </v-btn>

                                        <!-- IdReferenciaOrigen -->
                                        <v-chip color="#339DBF" small rounded outlined
                                            v-if="tieneIdReferencia"
                                        >
                                            <span class="font-weight-bold">
                                                ID: {{ form.IdReferenciaOrigen }}
                                            </span>
                                            <v-icon small right @click="removeReferencia()" v-if="action=='create'">mdi-close-circle</v-icon>
                                        </v-chip>

                                    </v-card-subtitle>
                                    <v-divider class="my-0"></v-divider>
                                    <v-card-text>
                                        <v-row>
                                            <!-- IdTipoReferenciaOrigen -->
                                            <v-col cols="12" sm="4" md="12">
                                                <v-select dense outlined
                                                    :items="meta.tiposReferencia"
                                                    label="Tipo"
                                                    v-model="form.IdTipoReferenciaOrigen"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoReferenciaOrigen')"
                                                    :error-messages="form.errors.get('IdTipoReferenciaOrigen')"
                                                    @change="() => {
                                                        form.IdEstablecimientoOrigen = null
                                                        form.EstablecimientoOrigen = null
                                                        form.NroReferenciaOrigen = null
                                                        form.FechaReferencia = null
                                                    }"
                                                    :readonly="tieneIdReferencia"
                                                    :clearable="!tieneIdReferencia"
                                                    :disabled="action !='create'"
                                                ></v-select>
                                            </v-col>
                                            <!-- IdEstablecimientoOrigen -->
                                            <v-col cols="12" sm="8" md="12">
                                                <v-text-field dense outlined
                                                    label="Establecimiento"
                                                    v-model="form.EstablecimientoOrigen"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdEstablecimientoOrigen')"
                                                    :error-messages="form.errors.get('IdEstablecimientoOrigen')"
                                                    :append-icon="form.IdTipoReferenciaOrigen? ( !tieneIdReferencia? 'mdi-magnify': null): null"
                                                    @click:append="openSearchEstablecimiento()"
                                                    readonly
                                                     :disabled="!form.IdTipoReferenciaOrigen || action != 'create'"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- NroReferenciaOrigen -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    label="Número"
                                                    placeholder="00000-00000"
                                                    v-model="form.NroReferenciaOrigen"
                                                    hide-details="auto"
                                                    :error="form.errors.has('NroReferenciaOrigen')"
                                                    :error-messages="form.errors.get('NroReferenciaOrigen')"
                                                    :disabled="!form.IdTipoReferenciaOrigen || action != 'create'"
                                                    :readonly="tieneIdReferencia"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- FechaReferencia -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    type="date"
                                                    label="Fecha"
                                                    v-model="form.FechaReferencia"
                                                    hide-details="auto"
                                                    :error="form.errors.has('FechaReferencia')"
                                                    :error-messages="form.errors.get('FechaReferencia')"
                                                    :disabled="!form.IdTipoReferenciaOrigen || action != 'create' "
                                                    :readonly="tieneIdReferencia"
                                                ></v-text-field>
                                            </v-col>
                                            <v-col cols="12" v-if="form.errors.has('IdReferenciaOrigen')">
                                                <v-alert dense outlined type="error">
                                                    {{ form.errors.get('IdReferenciaOrigen') }}
                                                </v-alert>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>

                            <!-- Tipo atencion -->
                            <!-- <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        <b>TIPO ATENCIÓN</b>
                                    </v-card-subtitle>
                                    <v-divider class="my-0"></v-divider>
                                    <v-card-text class="pt-0">
                                        <v-row class="align-center">
                                            <v-col md="6">
                                                <v-radio-group class="mt-2 custom-label"
                                                    outlined
                                                    hide-details="auto"
                                                    v-model="form.IntraExtraMural"
                                                    column
                                                    :error="form.errors.has('IntraExtraMural')"
                                                    :error-messages="form.errors.get('IntraExtraMural')"
                                                    >
                                                    <v-radio
                                                        label="Intra mural"
                                                        value="I"
                                                        :disabled="action !='create'"
                                                    ></v-radio>
                                                    <v-radio
                                                        label="Extra mural"
                                                        value="E"
                                                        :disabled="action !='create'"
                                                    ></v-radio>
                                                </v-radio-group>

                                            </v-col>
                                            <v-col md="4">
                                                <v-checkbox dense
                                                    v-if="form.IntraExtraMural == 'I'"
                                                    class="custom-label"
                                                    outlined
                                                    hide-details="auto"
                                                    v-model="form.Interconsulta"
                                                    label="Interconsulta"
                                                    :disabled="action !='create'"
                                                    color="indigo"
                                                ></v-checkbox>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col> -->
                             <!-- DATOS SOLICITANTE -->
                             <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        <b>SOLICITANTE</b>
                                    </v-card-subtitle>
                                    <v-divider class="my-0"></v-divider>
                                    <v-card-text >
                                        <v-row class="align-center">
                                            <v-col cols="12" sm="6" md="12">
                                                <v-text-field dense outlined
                                                   type="text"
                                                    label="Nombres Completos"
                                                    v-model="form.NombreSolicitante"
                                                    hide-details="auto"
                                                    :error="form.errors.has('NombreSolicitante')"
                                                    :error-messages="form.errors.get('NombreSolicitante')"
                                                    @input="cleanNumbers"
                                                    :disabled="action !='create'"
                                                ></v-text-field>
                                            </v-col>
                                            <v-col cols="12" sm="6" md="12">
                                                <v-text-field dense outlined
                                                    v-mask="'############'"
                                                    label="Teléfono"
                                                    v-model="form.Telefono"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Telefono')"
                                                    :error-messages="form.errors.get('Telefono')"
                                                     maxlength="9"
                                                     @input="validatePhone"
                                                    :disabled="action !='create'"
                                                ></v-text-field>
                                             
                                            </v-col>
                                            <v-col cols="12"  >
                                                <v-card outlined>
                                                    <v-card-subtitle class="warning--text py-2">
                                                        <v-icon color="warning" class="mr-2">mdi-alert</v-icon>
                                                        <b>  Aviso: Los datos ingresados serán verificados y auditados regularmente. 
                                                            Proporcionar información falsa podría derivar en sanciones.</b>
                                                    </v-card-subtitle>
                                                </v-card>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>

                        </v-row>
                    </v-col>
                </v-row>
                <v-row>
                    <!-- ATENCIÓN VINCULADA -->
                    <v-col cols="12" v-if="form.GeneraOrden">
                        <v-card outlined>
                            <v-card-subtitle class="d-flex py-2">
                                <b>ATENCIÓN VINCULADA</b>
                                <v-btn color="info" x-small
                                    @click="buscarReceta('ver')"
                                    v-if="action !='create' && form.IdRecetaV"
                                >
                                    <v-icon small>mdi-table-eye</v-icon>
                                </v-btn>

                                <v-spacer></v-spacer>
                            </v-card-subtitle>
                            <v-divider class="my-0"></v-divider>
                            <v-card-text class="pa-0">
                                <v-tabs background-color="#0c3d5b" dark class="ma-0"
                                    v-model="tab"
                                    align-tabs="center"
                                    >
                                    <v-tab>Orden</v-tab>
                                    <v-tab v-if="form.OrdenExterna">Diagnósticos</v-tab>
                                    <v-tab v-if="form.OrdenExterna">Procedimientos</v-tab>
                                </v-tabs>
                                <v-tabs-items v-model="tab" class="pa-3 pt-0">
                                    <v-tab-item>
                                        <v-row class="mt-2">
                                            <v-col cols="12" class="pb-0">
                                                <label>
                                                    <input type="checkbox"
                                                    @change="OrdenExterna"
                                                    :disabled="action !='create'"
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
                                                    type="number"
                                                    min="1"
                                                    :disabled="action !='create' || form.OrdenExterna"
                                                    @keyup.enter="buscarReceta('validar')"
                                                ></v-text-field>
                                            </v-col>
                                            <v-col cols="12" v-if="form.SincronizaLab == '1'">
                                                <v-autocomplete  dense outlined clearable
                                                    :disabled="action !='create'"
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
                                                    :disabled="action !='create'"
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
                                            <v-col cols="12" sm="12">
                                                <SelectDx
                                                    ref="SelectDx"
                                                    :IdFuenteFinanciamiento="form.IdFuenteFinanciamiento"
                                                    @change="changeDiagnostico"
                                                    return-object
                                                    :disabled="action !='create'"
                                                />
                                                <error-message class="ml-2" :message="this.form.errors.get('Diagnosticos')"></error-message>
                                            </v-col>
                                            <v-col cols="12">
                                                <v-data-table disable-sort disable-filtering hide-default-footer
                                                    v-if="form.Diagnosticos.length > 0"
                                                    :headers="headersDx" dense
                                                    :items="form.Diagnosticos"
                                                    :items-per-page="20"
                                                    class="rounded elevation-2">

                                                    <template v-slot:[`item.Nombre`]="{ item }">
                                                        <span>{{ item.Nombre.substring(0, 70) | capitalize }}</span>
                                                    </template>
                                                    <template v-slot:[`item.IdSubClasificacionDx`]="{ item, index }" >
                                                        <select
                                                            :disabled="action !='create'"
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

                                                    <template v-if="action =='create'" v-slot:[`item.delete`]="{ item }">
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
                                            <v-col cols="12" sm="12">
                                                <SelectProcedimiento label="Procedimiento"
                                                v-if="form.IdTipoFinanciamiento && form.IdServicioIngreso"
                                                    ref="SelectProcedimiento"
                                                    :IdTipoFinanciamiento="form.IdTipoFinanciamiento"
                                                    :IdServicioIngreso="form.IdServicioIngreso"
                                                    @change="changeProcedimiento"
                                                    return-object
                                                    :disabled="action !='create'"
                                                />
                                                <error-message class="ml-2" :message="this.form.errors.get('Procedimientos')"></error-message>
                                            </v-col>
                                            <v-col cols="12">
                                                <v-data-table disable-sort disable-filtering hide-default-footer
                                                    v-if="form.Procedimientos.length > 0"
                                                    :headers="headersProc" dense
                                                    :items="form.Procedimientos"
                                                    :items-per-page="20"
                                                    class="rounded elevation-2">

                                                    <template v-slot:[`item.Nombre`]="{ item }">
                                                        <span>{{ item.Nombre.substring(0, 50) | capitalize }}</span>
                                                    </template>
                                                    <template v-slot:[`item.IdDiagnostico`]="{ item, index }" >
                                                        <select
                                                            v-model="item.IdDiagnostico"
                                                            :disabled="action !='create'"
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
                                                            :readonly="action !='create'"
                                                            :class="{
                                                                'input-cell': true,
                                                                'input-invalid': form.errors.has(`Procedimientos.${index}.Cantidad`)
                                                            }"
                                                        >
                                                        </input>
                                                    </template>

                                                    <template v-if="action =='create'" v-slot:[`item.delete`]="{ item }">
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
                        </v-card>
                    </v-col>
                    <v-col cols="12" class="py-0" v-if="_deleteErrors.length">
                        <v-alert text color="warning" class="mb-0">
                            <ul class="mb-0">
                                <li v-for="error, key in _deleteErrors" :key="key">
                                    {{ error }}
                                </li>
                            </ul>
                        </v-alert>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>

                <v-btn class="info" dark
                    v-if="form.Paciente.IdPaciente"
                    @click="goHojaFiliacion(form.Paciente.IdPaciente)"
                >
                    <v-icon>mdi-printer</v-icon>&nbsp;Hoja de filiación
                </v-btn>

                <v-chip color="orange"
                    text-color="white"
                    v-if="form.EsCitaAdicional"
                >
                    <v-icon left small> mdi-star</v-icon>
                    Es cita adicional
                </v-chip>

                <v-spacer />



                <div v-if="_generarFuaEnCita && this.form.IdAtencion" class="mr-3">
                    <v-btn
                        v-if="!form.IdFua"
                        @click="openFuaForm()"
                        color="warning"
                    >
                        <v-icon left>mdi-auto-fix</v-icon>
                        Generar FUA
                    </v-btn>
                    <v-btn v-else
                        @click="openFuaForm('report')"
                        color="info"
                    >
                        <v-icon left>mdi-table</v-icon>
                        FUA
                    </v-btn>
                </div>

                <v-btn color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Crear
                </v-btn>
                <v-btn color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Actualizar
                </v-btn>
                <v-btn color="error"
                    v-if="action=='delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>

        <PrintTicket ref="PrintTicket"/>
        <FuaForm ref="FuaForm"  @submited="handleFuaForm"/>

        <BuscarEstablecimiento ref="BuscarEstablecimiento"
            @click:select="setEstablecimiento($event)"
        />

        <ConsultaReferencia ref="ConsultaReferencia" can-select @click:select="handleConsultaReferencia" />
        <RecetaVinculada ref="RecetaVinculada"/>
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex';
import InfoPaciente from './InfoPaciente.vue';
import ErrorMessage from '@/components/common/ErrorMessage.vue'
import InfoFiliacion from './InfoFiliacion.vue'
import PrintTicket from './PrintTicket.vue'
import FuaForm from '@moduleSIS/components/Fua/FuaForm.vue'
import AdmisionHistorial from './AdmisionHistorial.vue'
import RecetaVinculada from './RecetaVinculada.vue'

import SelectProcedimiento from '@moduleCE/components/Procedimiento/SelectProcedimiento.vue'
import SelectDx from '@moduleCommon/components/Select/SelectDx.vue'

export default {
    components: {
        InfoPaciente,
        ErrorMessage,
        InfoFiliacion,
        PrintTicket,
        FuaForm,
        AdmisionHistorial,
        RecetaVinculada,
        SelectProcedimiento,
        SelectDx
    },
    data() {
        return {
            icon: 'mdi-folder-account',
            title: 'ADMISIÓN - CE',
            apiResource: '/externa/admisiones',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdAtencion: null,
                IdTipoServicio: null,
                IdOrigenAtencion: null,
                IdEspecialidad: null,
                IdServicioIngreso: null,
                IdMedicoIngreso: null,
                FechaIngreso: null,
                HoraInicio: null,
                HoraFin: null,
                NombreSolicitante: null,
                Telefono: null,
                IdTipoEdad: null,
                Edad: null,
                IdFua: null, // (new)

                // Financiamiento:
                IdFuenteFinanciamiento: null,
                IdTipoFinanciamiento: null,
                IdCuenta: null,
                IdOrdenPago: null,

                // Referencia (datos adicionales):
                IdTipoReferenciaOrigen: null,
                IdEstablecimientoOrigen: null,
                NroReferenciaOrigen: null,
                FechaReferencia: null, // (citas)
                NroExpediente: null,
                IdReferenciaOrigen: null,
                IdEstadoReferencia: null,

                IdProgramacion: null,

                Paciente: {
                    IdPaciente: null,
                    DocIdentidad: null,
                    IdDocIdentidad: null,
                    NroDocumento: null,
                    ApellidosNombres: null,
                    FechaNacimiento: null,
                    IdTipoSexo: null,
                    TipoSexo: null,
                    NumeroHistoria: null,
                    NumeroArchivo: null,
                    Imagen: null,
                    Telefono: null,
                },

                Filiacion: {
                    IdSiaSis: null,
                    CodigoAsegurado: null,
                    CodigoEstab: null,
                    UbicacionEstab: null,
                    DescripcionEstab: null,
                    Estado: null,
                    FechaCaducidad: null,
                },

                EstablecimientoOrigen: null,

                EsCitaAdicional: null,
                IdEstadoCuenta: null,
                IdEstadoAtencion: null,
                IdEstadoCita: null,
                IdProductoCita: null,
                IdCita: null,
                EsCitaAdicional: false,

                //IdCuentaVinculada:null,
                IdRecetaV:null,
                IdEmpleadoPrueba: null,
                EsPrograma: '0',
                OrdenExterna: false,
                SincronizaLab: null,
                GeneraOrden:false,

                Procedimientos: [],
                Diagnosticos: [],

                IntraExtraMural: 'I',
                Interconsulta: null,


            }),

            IdDiagnostico: null, //REVISAR
            IdProducto: null, //REVISAR

            action: null,

            meta: {
                tiposServicios: [],
                origenesAtencion: [],
                especialidades: [],
                medicos: [],
                fuentesFinanciamiento: [],
                tiposFinanciamiento: [],
                tiposReferencia: [],
                tiposEdad: [],
                servicios: [],
                empleados: [],
                subClasificacionDx: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            loadingProgramacion: false,
            searchingFiliacion: false,

            loadingHistorial: false,
            historial: [],

            itemAux: null, // pra websocket
            ocupado: null,
            estadoCupo: false, // maneja estado cupo si fue liberado

            tab: 0,

            headersDx: [
                { text: "Diagnóstico", value: "Nombre" },
                { text: "Tipo", value: "IdSubClasificacionDx",align: "center" },
                { text: "Acciones", value: "delete", align: "center" },
            ],
            headersProc: [
                { text: "Procedimiento", value: "Nombre" },
                { text: "Diagnóstico", value: "IdDiagnostico", align: "center" },
                { text: "Cant. Solicitada", value: "Cantidad", align: "center" },
                { text: "Acciones", value: "delete", align: "center" },
            ],
            IdClasificacionDx: 1,
            RupturaAdscripcion: 0,
            ID_ORIGEN_REFERENCIA_CE: 12,
            ID_TIPO_SERVICIO_TELESALUD: 9,
        }
    },

    watch:{
        'form.IdOrigenAtencion': {
            handler: 'watcherReferencia'
        },

        'form.Filiacion': {
            handler: 'watcherReferencia',
            deep: true
        }
    },

    created(){
        window.addEventListener('beforeunload', this.handleBeforeUnload);
    },

    computed: {
        ...mapState({
            config: state => state.system.config,
            origenesAtencion: (state) => state.repo.maestras.origenesAtencion,
        }),

        _codigoEstab() {
            return this.config.CodigoEstablecimiento
        },

        esDeNuestroEstab() {
            return this.form.Filiacion.CodigoEstab == this.config.CodigoEstablecimiento //this.config.CodigoEstablecimiento
        },

        _tiposFinanciamiento() {
            return this.meta.fuentesFinanciamiento.find(item => item.value==this.form.IdFuenteFinanciamiento)?.tarifas || []
        },

        _tiposConsulta() {
            return this.meta.especialidades.find(item => item.value==this.form.IdEspecialidad)?.productos || []
        },

        _deleteErrors() {
            let errors = []

            const keys = ['Atencion', 'Consumos', 'Triaje', 'MovimientoHistoria', 'Cita']

            keys.forEach(key => {
                if(this.form.errors.has(key)) {
                    errors.push(this.form.errors.get(key))
                }
            })
            return errors
        },

        _generarFuaEnCita() {
            return this.meta.servicios.find(s => s.value==this.form.IdServicioIngreso)?.GeneraFuaEnCita || false
        },

        tieneIdReferencia(){
            return !!this.form.IdReferenciaOrigen
        },

        esReferencia(){
            return this.form.IdOrigenAtencion == this.ID_ORIGEN_REFERENCIA_CE
        },

        esTeleSalud(){
            return this.form.IdTipoServicio == this.ID_TIPO_SERVICIO_TELESALUD
        },

        origenSinTipoTelesalud(){
            return this.origenesAtencion.find( origen => origen.IdTipoServicio == this.ID_TIPO_SERVICIO_TELESALUD && origen.Codigo == 'S')
        }
    },

    methods: {

        watcherReferencia(){
            if( !this.form.IdAtencion && this.form.IdFuenteFinanciamiento == 3){
                if(!this.esDeNuestroEstab){
                    if(this.RupturaAdscripcion == 1) this.form.IdOrigenAtencion = 10 // Casa
                    else{
                        this.form.IdTipoReferenciaOrigen = 1
                        this.form.IdOrigenAtencion = this.ID_ORIGEN_REFERENCIA_CE
                    }
                }
            }
        },

        async handleBeforeUnload(event) {
            if(this.estadoCupo && this.itemAux) await this.ocuparLiberarCupo(this.itemAux,'cerrar')
            Echo.leave("cita");
            Echo.leave("cupo");
        },
    
        cleanNumbers(event) {
            // Eliminar los números del texto ingresado
            this.form.NombreSolicitante = this.form.NombreSolicitante.replace(/[0-9]/g, '');
            this.form.NombreSolicitante = this.form.NombreSolicitante.trim();
        },
        cleanPhoneInput() {
            // Eliminar caracteres no numéricos (como - o +)
            this.form.Telefono = this.form.Telefono.replace(/[^0-9]/g, '');
        },
        
        validatePhone(value) {
            const invalidNumbers = [
                "0000000", // Fijo
                "1234567", // Fijo
                "1111111", // Fijo
                "9999999", // Fijo
                "2222222",
                "3333333",
                "4444444",
                "5555555",
                "6666666",
                "7777777",
                "8888888",
                "000000000", // Móvil
                "123456789", // Móvil
                "111111111", // Móvil
                "999999999", // Móvil
            ];
            // Limpiar cualquier carácter no numérico
            let cleanedValue = value.replace(/[^0-9]/g, '');

            // Verificar si el número está en la lista de números inválidos
            if (invalidNumbers.includes(cleanedValue)) {
                this.form.Telefono = ''; // Resetea si el número es inválido
                return;
            }

            // // Validar que el número tenga entre 7 y 9 caracteres
            if (cleanedValue.length  && cleanedValue.length ) {
                this.form.Telefono = cleanedValue; // Asignar el número limpio si es válido
            } else {
                this.form.Telefono = ''; // Limpiar el campo si el número no es válido
            }
         
        },
        goHojaFiliacion(IdPaciente) {
            window.open(`/archivoclinico/pacientes/${IdPaciente}/hoja-filiacion`, '_blank')
        },

        async ocuparLiberarCupo(item,action){
            try {
                await axios.post(`${this.apiResource}/evento/message`,{
                    ...item, 'action':action
                })
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al eliminar cupo')
            }
        },

        openBuscarReferencia() {
            const payload = {
                IdTipoDocumento: this.form.Paciente.IdDocIdentidad,
                NumeroDocumento: this.form.Paciente.NroDocumento,
                blockNumeroDocumento: true,
            }
            this.$refs.ConsultaReferencia.open(payload)
        },

        handleConsultaReferencia(data) {
            this.form.IdEstablecimientoOrigen = data.IpressOrigen.IdEstablecimiento;
            this.form.NroReferenciaOrigen = data.NumeroReferencia;
            this.form.FechaReferencia = data.FechaEnvio? this.$moment(data.FechaEnvio).format('YYYY-MM-DD'): null;
            this.form.EstablecimientoOrigen = `${data.IpressOrigen.Codigo} - ${data.IpressOrigen.Nombre}`
            this.form.IdReferenciaOrigen = data.IdReferencia
            this.form.IdEstadoReferencia = data.Estado.IdEstado
        },

        removeReferencia(){
            this.form.IdEstablecimientoOrigen = null
            this.form.NroReferenciaOrigen = null
            this.form.FechaReferencia = null
            this.form.EstablecimientoOrigen = null
            this.form.IdReferenciaOrigen = null
        },

        openFuaForm() {
            if(!this.form.IdFua) {
                this.$refs.FuaForm.open({action: 'create', item: {IdAtenciones: [this.form.IdAtencion], Manual: true}})
            }else {
                // this.$refs.FuaForm.open({action: 'edit', item: {IdFua: this.form.IdFua}})
                // abrir path en otra ventana
                const url = `/sis/fuas/${this.form.IdFua}/pdf`
                window.open(url, '_blank')
            }
        },

        handleFuaForm({action, item}) {
            // console.log('handleFuaForm', data)
            this.form.IdFua = item.IdFua
        },

        openSearchEstablecimiento() {
            const noMinsa = this.form.IdTipoReferenciaOrigen!=1
            this.$refs.BuscarEstablecimiento.openForm(noMinsa)
        },

        setEstablecimiento({item}) {
            this.form.IdEstablecimientoOrigen = item.IdEstablecimiento
            this.form.EstablecimientoOrigen = `${item.Codigo} - ${item.Nombre}`
        },

        removePaciente() {
            this.form.Paciente.IdPaciente = null
            this.form.Paciente.NroDocumento = null
            this.form.Paciente.ApellidosNombres = null
            this.form.Paciente.FechaNacimiento = null

            this.IdPaciente = null
            this.DocIdentidad = null
            this.IdDocIdentidad = null
            this.NroDocumento = null
            this.ApellidosNombres = null
            this.FechaNacimiento = null
            this.IdTipoSexo = null
            this.TipoSexo = null
            this.NumeroHistoria = null
            this.NumeroArchivo = null
            this.Imagen = null
            this.Telefono = null

            this.form.IdTipoEdad = null
            this.form.Edad = null

            this.form.Filiacion.IdSiaSis = null
            this.form.Filiacion.CodigoAsegurado = null
        },

        setPaciente(data) {
            const beforeIdPaciente = this.form.Paciente.IdPaciente

            this.form.Paciente.IdPaciente = data.IdPaciente
            this.form.Paciente.DocIdentidad = data.DocIdentidad
            this.form.Paciente.IdDocIdentidad = data.IdDocIdentidad
            this.form.Paciente.NroDocumento = data.NroDocumento
            this.form.Paciente.ApellidosNombres = data.ApellidosNombres
            this.form.Paciente.FechaNacimiento = data.FechaNacimiento
            this.form.Paciente.IdTipoSexo = data.IdTipoSexo
            this.form.Paciente.TipoSexo = data.TipoSexo
            this.form.Paciente.NumeroHistoria = data.NumeroHistoria
            this.form.Paciente.NumeroArchivo = data.NumeroArchivo
            this.form.Paciente.Imagen = data.Imagen
            this.form.Paciente.Telefono = data.Telefono

            this.form.IdTipoEdad = data.IdTipoEdad
            this.form.Edad = data.Edad
            // TODO: consultar si tiene sis
            if(beforeIdPaciente!=data.IdPaciente){
                this.form.Filiacion.IdSiaSis = null
                this.form.Filiacion.CodigoAsegurado = null
                this.form.Filiacion.CodigoEstab = null
                this.form.Filiacion.UbicacionEstab = null
                this.form.Filiacion.DescripcionEstab = null
                this.form.Filiacion.Estado = null
                this.form.Filiacion.FechaCaducidad = null

                this.form.IdFuenteFinanciamiento = null
                this.form.IdTipoFinanciamiento = null
                this.consultaFiliacionSis(this.form.Paciente.IdPaciente)
            }

            this.getHistorial(this.form.Paciente.IdPaciente)
        },

        async open({action, item=null}) {
            //console.warn('AdmisionForm.vue > open', action, item)
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.itemAux = item
            this.estadoCupo = true

            if(action=='create') {
                this.$nextTick(() => {
                    this.$refs.InfoPaciente.openBuscarPaciente()
                })
            }

            if(!this.loadedMeta) await this.getMeta()
            if(action==='create') {

                const programacion = await this.getProgramacion(item.IdProgramacion)
                this.form.IdProgramacion = programacion.IdProgramacion
                this.form.IdTipoServicio = programacion.IdTipoServicio
                this.form.IdEspecialidad = programacion.IdEspecialidad
                this.form.IdServicioIngreso = programacion.IdServicio
                this.form.SincronizaLab = programacion.SincronizaLab
                this.form.GeneraOrden = programacion.GeneraOrden
                this.form.IdMedicoIngreso = programacion.IdMedico
                this.form.FechaIngreso =  this.$moment(programacion.Fecha).format('YYYY-MM-DD')
                this.form.HoraInicio = item.HoraInicio
                this.form.NombreSolicitante = item.NombreSolicitante
                this.form.Telefono = item.Telefono
                this.form.HoraFin = item.HoraFin
                this.form.EsCitaAdicional = false
                if(this.esTeleSalud) this.form.IdOrigenAtencion = this.origenSinTipoTelesalud.IdOrigenAtencion
                else this.form.IdOrigenAtencion = 10 // CE - Domicilio
                this.form.IdEstadoCuenta = 1 // ABIERTO
                this.form.IdEstadoAtencion = 1 // REGISTRADO
                this.form.IdEstadoCita = 1 // SEPARADA
                this.form.EsCitaAdicional  = item.EsCitaAdicional

                if( this._tiposConsulta.length > 0) {
                    this.form.IdProductoCita = this._tiposConsulta[0].value
                }
                this.RupturaAdscripcion = programacion.RupturaAdscripcion
            } else {
                const admision = await this.getAdmision(item.IdAtencion)
                admision.FechaIngreso = admision.FechaIngreso? this.$moment(admision.FechaIngreso).format('YYYY-MM-DD'): null
                admision.FechaReferencia = admision.FechaReferencia? this.$moment(admision.FechaReferencia).format('YYYY-MM-DD'): null
                this.form.fill(admision)

                this.getHistorial(this.form.Paciente.IdPaciente)
            }
        },
        async close() {
            //elimino el cupo creado y lanzo websocket
            if (this.action == 'create' && !this.itemAux.EsCitaAdicional) {
                await this.ocuparLiberarCupo(this.itemAux,'cerrar')
            }
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.historial = []
            this.estadoCupo = false
        },

        async getHistorial(IdPaciente) {
            try {
                this.loadingHistorial = true
                this.historial = []
                const {data} = await axios.get(`${this.apiResource}/paciente/${IdPaciente}/historial`)
                this.historial = data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al obtener el historial')
            } finally {
                this.loadingHistorial = false
            }
        },

        async getProgramacion(id) {
            try {
                this.loadingProgramacion = true
                const {data} = await this.form.get(`/externa/programaciones-medicas/${id}`)
                return data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al obtener la programación')
            } finally {
                this.loadingProgramacion = false
            }
        },

        async getAdmision(id) {
            try {
                this.loading = true
                const {data} = await this.form.get(`${this.apiResource}/${id}`)
                return data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al obtener los datos de la admisión')
            } finally {
                this.loading = false
            }
        },

        async consultaFiliacionSis(IdPaciente){
            this.$refs.ConsultaFiliacion.form.TipoBusqueda = 'PorIdPaciente'
            this.$refs.ConsultaFiliacion.form.IdPaciente = IdPaciente
            const data = await this.$refs.ConsultaFiliacion.getData()
            this.$refs.ConsultaFiliacion.clickAccept();
            this.$refs.ConsultaFiliacion.closeForm()
        },

        handleConsultaFiliacion({filiacion}) {
            if(filiacion!==null) {
                this.$refs.ConsultaFiliacion.closeForm()
                this.form.Filiacion.IdSiaSis = filiacion.idSiasis
                this.form.Filiacion.CodigoAsegurado = filiacion.CodigoAsegurado
                this.form.Filiacion.CodigoEstab = filiacion.CodigoEstablAdscripcion
                this.form.Filiacion.UbicacionEstab = filiacion.DescEESSUbigeo
                this.form.Filiacion.DescripcionEstab = filiacion.Establecimiento
                this.form.Filiacion.Estado = filiacion.Estado
                this.form.Filiacion.FechaCaducidad = filiacion.FechaCaducidad

                // configurar financiamiento en sis
                this.form.IdFuenteFinanciamiento = 3
                this.form.IdTipoFinanciamiento = 2

            }          
            console.log('esreferencia::'+this.esReferencia);
            
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaAdmisionForm',
                }
                const {data} = await this.form.get('/externa/common', {params})
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al obtener los metadatos')
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit(){
            // verificar citas mayores a la fecha de hoy
            const citasPosteriores = this.historial.filter(item => {
                // const now = this.$moment('2023-12-12T16:30:00.000000Z')
                const now = this.$moment()
                const fecha = this.$moment(item.Fecha)
                return fecha.isAfter(now, 'day')
            })

            if(citasPosteriores.length > 0) {
                //if(!confirm(message)) return
                const message = `Existen ${citasPosteriores.length} CITAS mayores a HOY (color rojo). ¿Desea continuar?`
                this.$store.dispatch("SHOW_CONFIRM", {
                    title: "",
                    message: message,
                    callback: () => {
                        this.submit();
                    },
                });
            }else{
                await this.submit();
            }


        },

        async submit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdAtencion}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Cita registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                    this.$refs.PrintTicket.open(data.data.IdAtencion)

                    let formData = data.data
                    formData.FechaIngreso = this.$moment(formData.FechaIngreso).format('YYYY-MM-DD')
                    formData.FechaReferencia = formData.FechaReferencia? this.$moment(formData.FechaReferencia).format('YYYY-MM-DD'): null
                    this.form.fill(data.data)
                    this.action = 'show'

                    if(!this._generarFuaEnCita) {
                        this.close()
                    }
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Cita actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                    this.close()
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Cita eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
                    this.close()
                }
            } catch (error) {
                this.$toast('error', error.message)
                if(error.response && error.response.data && error.response.data.errors){
                    this.errorTab(error.response.data.errors)
                }

            } finally {
                this.saving = false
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
                const params = {
                    IdRecetaV: this.form.IdRecetaV,
                    IdPaciente: this.form.Paciente.IdPaciente,
                    IdAtencion: this.form.IdAtencion,
                    action: action
                }
                const {data} = await this.form.get(`/externa/receta-vinculada`, {params})

                this.$refs.RecetaVinculada.open(data)
            } catch (error) {
                if (error.response && error.response.status != 422) {
                    this.$toast("error", error.message);
                }
                console.error(error.message)
            } finally {
                this.loading = false
            }

        },

        changeProcedimiento(data){

            let proc = {
                'IdProducto'    : null,
                'Nombre'        : null,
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
                this.form.Procedimientos.push(proc)
            }
            this.$refs.SelectProcedimiento.$refs.autocomplete.internalValue = null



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

        removeDxProc(item, tipo){

            if (tipo == 'Dx') {
                const index = this.form.Diagnosticos.findIndex(x => x.IdDiagnostico == item.IdDiagnostico)
                if(index >= 0){
                    this.form.Diagnosticos.splice(index, 1)
                    const procedimiento = this.form.Procedimientos.find(x => x.IdDiagnostico == item.IdDiagnostico)
                    if(procedimiento) procedimiento.IdDiagnostico = null
                    this.$toast("info", "Diagóstico eliminado")
                }
            }
            if(tipo == 'Proc'){
                const index = this.form.Procedimientos.findIndex(x => x.IdProducto == item.IdProducto)
                if(index >= 0){
                    this.form.Procedimientos.splice(index, 1)
                    this.$toast("info", "Procedimiento eliminado")
                }
            }

        },

        OrdenExterna(){
            if(this.form.OrdenExterna) this.form.IdRecetaV = ''
        }
        // comentario prueba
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

