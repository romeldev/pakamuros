<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">

                <ul class="nav nav-tabs">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#tab1">S (Subjetivo)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab2">O (Objetivo)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab3">A (Análisis)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab4">P (Plan)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab5">I (Intervenciones)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab6">E (Evolución)</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div id="tab1" class="tab-pane fade show active">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">S (Datos Subjetivos)</span>
                            <v-card-text>
                                <textarea rows="10"
                                    style="width: 100%; resize: vertical; background-color: white; border: 2px solid black; overflow-y: scroll;"
                                    label="Ingresar" v-model="form.DatosSubjetivos" hide-details="auto"
                                    :error="form.errors.has('DatosSubjetivos')"
                                    :error-messages="form.errors.get('DatosSubjetivos')">
                                </textarea>
                            </v-card-text>
                            <template>
                                <div v-if="validarbtnvereditar">
                                    <div class="d-flex justify-end">
                                        <v-btn class="flash" color="primary"
                                            @click="addRegSanitario('subjetivos')">Guardar</v-btn>
                                    </div>
                                </div>
                            </template>
                        </v-card>
                    </div>

                    <div id="tab2" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">O (Datos Objetivos)</span>
                            <v-card-text>
                                <textarea rows="10"
                                    style="width: 100%; resize: vertical; background-color: white; border: 2px solid black; overflow-y: scroll;"
                                    label="Ingresar" v-model="form.DatosObjetivos" hide-details="auto"
                                    :error="form.errors.has('DatosObjetivos')"
                                    :error-messages="form.errors.get('DatosObjetivos')">
                             </textarea>
                            </v-card-text>
                            <div class="d-flex justify-end" v-if="validarbtnvereditar">
                                <v-btn class="flash" color="primary"
                                    @click="addRegSanitario('objetivos')">Guardar</v-btn>
                            </div>
                        </v-card>
                    </div>

                    <div id="tab3" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">A (ANÁLISIS - DIAGNOSTICOS DE ENFERMERIA)</span>
                            <v-card-text>
                                <div >
                                    <v-row class="mb-2 " align="center">
                                     <v-col cols="10" sm="11" md="11">
                                        <v-textarea dense outlined rows="2"
                                        label="Ingresar"
                                        v-model="form.DescricionDiag"
                                        hide-details="auto"
                                        :error="form.errors.has('DescricionDiag')"
                                        :error-messages="form.errors.get('DescricionDiag')"
                                  
                                         style="background-color: white;"
                                         auto-grow
                                    ></v-textarea>
                                </v-col>
                                <v-col cols="2" sm="1" md="1">
                                    <!-- <v-btn color="primary" v-if="validarbtnvereditar"
                                        @click="addRegSanitario('analisis')">
                                        <v-icon left>mdi-plus</v-icon>
                                        Agregar</v-btn> -->
                                        <v-btn text v-if="validarbtnvereditar" @click="addRegSanitario('analisis')" >
                                            <v-icon  color="primary">mdi-plus</v-icon></v-btn>
                                    </v-col>
                                  </v-row>
                                </div>
                                <br>
                                <div v-for="(item, index) in DescricionDiagList" :key="index"
                                    class="reg-sanitario-item">
                                    <v-row class="mb-2 " align="center">
                                        <v-col cols="10" sm="11" md="11">
                                            <v-textarea dense outlined 
                                            v-model="item.descripcion"
                                            hide-details="auto"
                                            :error="form.errors.has('DescricionDiag')"
                                            :error-messages="form.errors.get('DescricionDiag')"
                                             rows="1"
                                            style="background-color: white;"
                                            disabled
                                        ></v-textarea>
                                      </v-col>
                          
                                      <v-col cols="2" sm="1" md="1">
                                            <!-- <v-btn color="red" @click="removeDescripcion('analisis', item)">
                                                <v-icon left style="color:white">mdi-delete</v-icon>
                                                <span style="color:white">Eliminar</span></v-btn> -->
                                                <v-btn text @click="removeDescripcion('analisis', item)" >
                                                    <v-icon  color="error">mdi-delete</v-icon></v-btn>
                                        </v-col>
                                    </v-row>
                                </div>
                            </v-card-text>
                        </v-card>
                    </div>
                    <!-- <div id="tab4" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">P (PLAN DE CUIDADOS)</span>
                            <v-card-text>
                                <div class="d-flex align-center">
                                        <v-textarea dense outlined rows="2"
                                        label="Ingresar"
                                        v-model="form.DescripcionPlan"
                                        hide-details="auto"
                                        :error="form.errors.has('DescripcionPlan')"
                                        :error-messages="form.errors.get('DescripcionPlan')"
                                        class="fecha-field"
                                        style="width: 300px; margin-right: 25px; position: relative; "
                                         auto-grow
                                    ></v-textarea>

                                    <v-btn color="primary" v-if="validarbtnvereditar" @click="addRegSanitario('plan')">
                                        <v-icon left>mdi-plus</v-icon>
                                        Agregar</v-btn>
                                </div>
                                <br>
                                <div v-for="(item, index) in DescripcionPlanList" :key="index"
                                    class="reg-sanitario-item">
                                     <v-textarea dense outlined rows="2"
                                        v-model="item.descripcion"
                                        hide-details="auto"
                                        :error="form.errors.has('DescripcionPlan')"
                                        :error-messages="form.errors.get('DescripcionPlan')"
                                        class="fecha-field"
                                        style="width: 300px; margin-right: 25px; position: relative; margin-bottom: 15px;"
                                        disabled
                                    ></v-textarea>
                                    <v-btn color="red" @click="removeDescripcion('plan', item)">
                                        <v-icon left style="color:white">mdi-delete</v-icon>
                                        <span  style="color:white">Eliminar</span></v-btn>
                                </div>
                            </v-card-text>
                        </v-card>
                    </div> -->
                    <div id="tab4" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">P (PLAN DE CUIDADOS)</span>
                            <v-card-text>
                                <div>
                                    <v-row class="mb-2 " align="center">
                                        <v-col cols="10" sm="11" md="11">
                                            <v-textarea dense outlined v-model="form.DescripcionPlan" label="Ingresar" hide-details="auto"
                                                :error="form.errors.has('DescripcionPlan')" clearable
                                                :error-messages="form.errors.get('DescripcionPlan')" auto-grow rows="1"
                                                style="background-color: white;">
                                            </v-textarea>
                                        </v-col>
                                        <v-col cols="2" sm="1" md="1">
                                            <!-- <v-btn color="primary" v-if="validarbtnvereditar" @click="addRegSanitario('plan')">
                                            <v-icon left>mdi-plus</v-icon>
                                            Agregar</v-btn> -->
                                            <v-btn text v-if="validarbtnvereditar" @click="addRegSanitario('plan')" >
                                                <v-icon  color="primary">mdi-plus</v-icon></v-btn>
                                        </v-col>
                                    </v-row>
                                </div>
                                <div v-for="(item, index) in DescripcionPlanList" :key="index"
                                    class="reg-sanitario-item">
                                    <v-row class="mb-2 " align="center">
                                        <v-col cols="10" sm="11" md="11">
                                            <v-textarea dense outlined v-model="item.descripcion" label="Ingresar" hide-details="auto"
                                                :error="form.errors.has('DescripcionPlan')" 
                                                :error-messages="form.errors.get('DescripcionPlan')"
                                                rows="1"
                                                style="background-color: white;" disabled>
                                            </v-textarea>
                                        </v-col>
                                        <v-col cols="2" sm="1" md="1">
                                            <!-- <v-btn color="red" @click="removeDescripcion('plan', item)">
                                                <v-icon class="white--text">mdi-delete</v-icon>
                                                <span class="white--text">Eliminar</span>
                                            </v-btn> -->
                                            <v-btn text @click="removeDescripcion('plan', item)" >
                                                <v-icon  color="error">mdi-delete</v-icon></v-btn>
                                        </v-col>
                                    </v-row>
                                </div>
                            </v-card-text>
                        </v-card>
                    </div>
                    <div id="tab5" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">I (INTERVENCIONES)</span>
                            <v-card-text>
                                <div >
                                    <v-row class="mb-2" align="center">
                                        <v-col cols="6" sm="3" md="3">
                                            <v-text-field dense hide-details outlined label="Fecha " type="date" :min="this.dateintervencion"
                                                v-model="form.FechaRegistroInter" @change="validofechaInter()" clearable
                                                 style="background-color: white; "></v-text-field>
                                        </v-col>
                                        <v-col cols="5" sm="2" md="2">
                                            <v-text-field dense hide-details outlined label="Hora " type="time" v-model="form.horaintervencion"
                                                @change="validarhora()"  clearable
                                                style="background-color: white;"></v-text-field>
                                        </v-col>
                                        <v-col cols="11" sm="6" md="6">
                                            <v-textarea dense hide-details outlined v-model="form.DescripcionInterv" label="Ingresar "

                                                :error="form.errors.has('DescripcionInterv')" clearable
                                                :error-messages="form.errors.get('DescripcionInterv')"
                                                  auto-grow rows="1" style="background-color: white; "
                                                ></v-textarea>
                                        </v-col>
                                        <v-col cols="2" sm="1" md="1">
                                            <!-- <v-btn color="primary" hide-details v-if="validarbtnvereditar"
                                            @click="addRegSanitario('intervenciones')">
                                            <v-icon left>mdi-plus</v-icon>
                                            Agregar</v-btn> -->
                                            <v-btn text v-if="validarbtnvereditar" @click="addRegSanitario('intervenciones')" >
                                                <v-icon  color="primary">mdi-plus</v-icon></v-btn>
                                        </v-col>
                                    </v-row>

                                </div>

                                <div v-for="(item, index) in DescripcionIntervList" :key="index"
                                    class="reg-sanitario-item">
                                    <v-row class="mb-2"  align="center">
                                        <v-col cols="6" sm="3" md="3">
                                            <v-text-field dense hide-details outlined label="Fecha " @change="validofechaInterEdit(index)"
                                                type="date" :min="minDateApertura" v-model="item.fecha" clearable
                                             style="background-color: white;"
                                                disabled></v-text-field>
                                        </v-col>
                                        <v-col cols="5" sm="2" md="2">
                                            <v-text-field dense outlined label="Hora " type="time" v-model="item.hora" clearable
                                                hide-details="auto" @change="validarhoraEdit(index)"
                                                style="background-color: white; " disabled></v-text-field>
                                        </v-col>
                                        <v-col cols="11" sm="6" md="6">
                                            <v-textarea dense hide-details outlined label="Ingresar"
                                                :error="form.errors.has('DescripcionInterv')" 
                                                :error-messages="form.errors.get('DescripcionInterv')"
                                                v-model="item.descripcion"
                                                rows="2"
                                                style="background-color: white; " disabled></v-textarea>
                                        </v-col>
                                        <v-col cols="2" sm="1" md="1">
                                            <!-- <v-btn hide-details color="red" v-if="validarbtnvereditar"
                                                @click="removeDescripcion('intervencion', item)">
                                                <v-icon small class="white--text">mdi-delete</v-icon>
                                                <span class="white--text">Eliminar</span>
                                            </v-btn> -->
                                            <v-btn text  v-if="validarbtnvereditar" @click="removeDescripcion('intervencion', item)" >
                                                <v-icon  color="error">mdi-delete</v-icon></v-btn>
                                        </v-col>
                                    </v-row>

                                </div>
                            </v-card-text>
                        </v-card>
                    </div>
                    <!-- <div id="tab5" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">I (INTERVENCIONES)</span>
                            <v-card-text>
                                <div >
                                    <v-row class="mb-2">
                                        <v-col cols="6" sm="3" md="3">
                                            <v-text-field label="Fecha " type="date" :min="this.dateintervencion"
                                                v-model="form.FechaRegistroInter" @change="validofechaInter()"
                                                 style="background-color: white; "></v-text-field>
                                        </v-col>
                                        <v-col cols="6" sm="3" md="3">
                                            <v-text-field label="Hora " type="time" v-model="form.horaintervencion"
                                                @change="validarhora()" 
                                                style="background-color: white; "></v-text-field>
                                        </v-col>
                                        <v-col cols="6" sm="3" md="3">
                                            <v-textarea dense outlined rows="2"
                                            label="Ingresar"
                                            v-model="form.DescripcionInterv"
                                            hide-details="auto"
                                            :error="form.errors.has('DescripcionInterv')"
                                            :error-messages="form.errors.get('DescripcionInterv')"
                                            
                                            style="width: 400px; right:25px; position: relative; "
                                             auto-grow
                                        ></v-textarea>
                                        </v-col>
                                    </v-row>
                                    <v-btn color="primary" v-if="validarbtnvereditar"
                                        @click="addRegSanitario('intervenciones')">
                                        <v-icon left>mdi-plus</v-icon>
                                        Agregar</v-btn>
                                </div>

                                <div v-for="(item, index) in DescripcionIntervList" :key="index"
                                    class="reg-sanitario-item">
                                    <v-row>
                                        <v-col cols="6" sm="3" md="3">
                                            <v-text-field label="Fecha " @change="validofechaInterEdit(index)"
                                                type="date" :min="minDateApertura" v-model="item.fecha"
                                                 style="background-color: white;"
                                                disabled></v-text-field>
                                        </v-col>
                                        <v-col cols="6" sm="3" md="3">
                                            <v-text-field label="Hora " type="time" v-model="item.hora"
                                                hide-details="auto" @change="validarhoraEdit(index)" 
                                                style="background-color: white; " disabled></v-text-field>
                                        </v-col>
                                        <v-col cols="6" sm="3" md="3">
                                            <v-textarea dense outlined rows="2"
                                            v-model="item.descripcion"
                                            hide-details="auto"
                                            :error="form.errors.has('DescripcionInterv')"
                                            :error-messages="form.errors.get('DescripcionInterv')"
                                            
                                            style="width: 400px; right:25px; position: relative; margin-bottom: 15px; "
                                            
                                            disabled
                                        ></v-textarea>
                                          </v-col>
                                    </v-row>
                                    <v-btn color="red" v-if="validarbtnvereditar"
                                        @click="removeDescripcion('intervencion', item)">
                                        <v-icon style="color:white"  left>mdi-delete</v-icon>
                                        <span style="color:white" >Eliminar</span></v-btn>
                                </div>
                            </v-card-text>
                        </v-card>
                    </div> -->
                    <div id="tab6" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">E (EVOLUCIÓN DE LAS INTERVENCIONES EJECUTADAS)</span>
                            <v-card-text>
                                <div >
                                    <v-row class="mb-2" align="center">
                                        <v-col cols="6" sm="3" md="3">
                                            <v-text-field dense hide-details outlined label="Fecha " type="date" v-model="form.FechaRegistroEvol"
                                                :min="this.dateevolucion" @change="validofechaEvolu()" clearable
                                                 style="background-color: white;"></v-text-field>
                                        </v-col>
                                        <v-col cols="5" sm="2" md="2">
                                            <v-text-field dense hide-details outlined label="Hora " type="time" v-model="form.horaevaluacion"
                                                @change="validarhoraEvolucion()"  clearable
                                                style="background-color: white;"></v-text-field>
                                        </v-col>
                                        <v-col cols="11" sm="6" md="6">
                                            <v-textarea dense hide-details outlined v-model="form.DescripcionEvol" label="Ingresar"
                                                :error="form.errors.has('DescripcionEvol')" clearable
                                                :error-messages="form.errors.get('DescripcionEvol')" 
                                                  auto-grow rows="1"
                                                style="background-color: white;"></v-textarea>
                                        </v-col>

                                        <v-col cols="2" sm="1" md="1">
                                            <!-- <v-btn hide-details color="primary" v-if="validarbtnvereditar"
                                            @click="addRegSanitario('evolucion')">
                                            <v-icon left>mdi-plus</v-icon>
                                            Agregar
                                        </v-btn> -->
                                        <v-btn text v-if="validarbtnvereditar" @click="addRegSanitario('evolucion')" >
                                            <v-icon  color="primary">mdi-plus</v-icon></v-btn>
                                        </v-col>
                                    </v-row>
                                </div>

                                <div v-for="(item, index) in DescripcionEvolList" :key="index"
                                    class="d-flex align-center my-1">
                                    <v-row class="mb-2" align="center">
                                        <v-col cols="6" sm="3" md="3">
                                            <v-text-field dense hide-details outlined label="Fecha" type="date" @change="validofechaEvoEdit(index)"
                                                v-model="item.fecha" :min="minDateApertura" clearable
                                                style="background-color: white; margin-right: 10px;"
                                                disabled></v-text-field>
                                        </v-col>
                                        <v-col cols="5" sm="2" md="2">
                                            <v-text-field dense hide-details outlined label="Hora " type="time" v-model="item.hora"
                                                @change="validarhoraEvoEdit(index)"  clearable
                                                style="background-color: white; " disabled></v-text-field>
                                        </v-col>
                                        <v-col cols="11" sm="6" md="6">
                                            <v-textarea dense hide-details outlined label="Ingresar"
                                                :error="form.errors.has('DescripcionEvol')" 
                                                :error-messages="form.errors.get('DescripcionEvol')" 
                                                v-model="item.descripcion"
                                                rows="2"
                                                 style="background-color: white; resize: none;  "
                                                disabled></v-textarea>
                                        </v-col>

                                        <v-col cols="2" sm="1" md="1">
                                            <!-- <v-btn color="red" hide-details v-if="validarbtnvereditar"
                                                @click="removeDescripcion('evaluacion', item)">
                                                <v-icon small class="white--text">mdi-delete</v-icon>
                                                <span class="white--text">Eliminar</span>
                                            </v-btn> -->
                                            <v-btn text  v-if="validarbtnvereditar" @click="removeDescripcion('evaluacion', item)" >
                                                <v-icon  color="error">mdi-delete</v-icon></v-btn>
                                            
                                        </v-col>

                                    </v-row>
                                </div>
                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <v-btn color="primary" @click="onSubmit()" v-if="action == 'create'" :loading="saving"
                                    :disabled="loadingForm">
                                    <v-icon left>fa-lock</v-icon>
                                    CERRAR NOTA DE ENFERMERIA</v-btn>
                                <v-btn color="orange lighten-1" @click="cerrarnotaenfermeria()" v-if="action == 'edit'"
                                    :loading="saving" :disabled="loadingForm">
                                    <v-icon left>fa-lock</v-icon>
                                    CERRAR NOTA DE ENFERMERIA</v-btn>
                                <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="saving"
                                    :disabled="loadingForm">Eliminar</v-btn>
                            </v-card-actions>
                        </v-card>
                    </div>
                    <!-- <div id="tab6" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">E (EVOLUCIÓN DE LAS INTERVENCIONES EJECUTADAS)</span>
                            <v-card-text>
                                <div class="reg-sanitario-item">
                                    <v-row>
                                        <v-col cols="12" sm="3" md="3">
                                            <v-text-field label="Fecha " type="date" v-model="form.FechaRegistroEvol"
                                                :min="this.dateevolucion" @change="validofechaEvolu()"
                                                 style="background-color: white;"></v-text-field>
                                        </v-col>
                                        <v-col cols="12" sm="3" md="3">
                                            <v-text-field label="Hora " type="time" v-model="form.horaevaluacion"
                                                @change="validarhoraEvolucion()" 
                                                style="background-color: white;"></v-text-field>
                                        </v-col>
                                        <v-col cols="12" sm="3"  md="3">
                                                <v-textarea dense outlined rows="2"
                                                label="Ingresar"
                                                v-model="form.DescripcionEvol"
                                                hide-details="auto"
                                                :error="form.errors.has('DescripcionEvol')"
                                                :error-messages="form.errors.get('DescripcionEvol')"
                                                
                                                style="width: 400px; right:25px; position: relative; "
                                                 auto-grow
                                            ></v-textarea>
                                        </v-col>
                                    </v-row>
                                    <v-btn color="primary" v-if="validarbtnvereditar"
                                        @click="addRegSanitario('evolucion')">
                                        <v-icon left>mdi-plus</v-icon>
                                        Agregar</v-btn>
                                </div>

                                <div v-for="(item, index) in DescripcionEvolList" :key="index"
                                    class="d-flex align-center my-1">
                                    <v-row>
                                        <v-col cols="12" md="4">
                                            <v-text-field label="Fecha" type="date" @change="validofechaEvoEdit(index)"
                                                v-model="item.fecha" :min="minDateApertura"
                                                style="background-color: white; margin-right: 20px;"
                                                disabled></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="4">
                                            <v-text-field label="Hora " type="time" v-model="item.hora"
                                                @change="validarhoraEvoEdit(index)" 
                                                style="background-color: white;" disabled></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="4">
                                            <v-textarea dense outlined rows="2"
                                            v-model="item.descripcion"
                                            hide-details="auto"
                                            :error="form.errors.has('DescripcionEvol')"
                                            :error-messages="form.errors.get('DescripcionEvol')"
                                            
                                            style="width: 400px; right:25px; position: relative;  margin-bottom: 15px;"
                                            
                                            disabled
                                        ></v-textarea>
                                          </v-col>
                                    </v-row>
                                    <v-btn color="red" v-if="validarbtnvereditar"
                                        @click="removeDescripcion('evaluacion', item)">
                                        <v-icon left style="color:white">mdi-delete</v-icon>
                                        <span style="color:white">Eliminar</span></v-btn>
                                </div>
                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <v-btn color="primary" @click="onSubmit()" v-if="action == 'create'" :loading="saving"
                                    :disabled="loadingForm">
                                    <v-icon left>fa-lock</v-icon>
                                    CERRAR NOTA DE ENFERMERIA</v-btn>
                                <v-btn color="orange lighten-1" @click="cerrarnotaenfermeria()" v-if="action == 'edit'"
                                    :loading="saving" :disabled="loadingForm">
                                    <v-icon left>fa-lock</v-icon>
                                    CERRAR NOTA DE ENFERMERIA</v-btn>
                                <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="saving"
                                    :disabled="loadingForm">Eliminar</v-btn>
                            </v-card-actions>
                        </v-card>
                    </div> -->
                </div>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>
<script>

import { mapState } from 'vuex'
import moment from "moment";

export default {
    data() {
        return {
            icon: 'notranslate mdi mdi-clipboard-edit-outline theme--light',
            title: 'APERTURA - NOTA DE ENFERMERIA',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,
            apiResource: '/enfermeria/notas-enfermeria',
            currentAction: '',
            currentItem: null,
            currentIndex: null,
            currentMessage: '',
            cont: -1,
            contanalisis: 0,
            contplan: -1,
            contintervanciones: -1,
            contevaluacion: -1,
            minDateApertura: '',
            fechaaperturaintervenciones: null,
            validarbtnvereditar: null,
            dateintervencion: null,
            dateevolucion: null,
            horaintervencion: null,
            horaevaluacion: null,
            today: this.getTodayDate(),
            form: new Form({
                FechaApertura: null,
                IdResponsable: null,
                DescricionDiag: null,
                DescripcionPlan: null,
                DescripcionInterv: null,
                DescripcionEvol: null,
                DatosSubjetivos: null,
                DatosObjetivos: null,
                IdNotaDiagnostico: null,
                IdNotaPlan: null,
                IdNota: null,
              //  FechaRegistroInter: this.getTodayDate(),
                FechaRegistroInter: this.$moment().format('YYYY-MM-DD'),
                // FechaRegistroEvol: this.getTodayDate(),
                FechaRegistroEvol: this.$moment().format('YYYY-MM-DD'),
                HoraApertura: this.obtenghoraactual(),
                
                horaintervencion: this.obtenghoraactual(),
                horaevaluacion: this.obtenghoraactual(),
                
                // horaintervencion: null,
                // horaevaluacion: null,

                // IdServicio: null,
            }),
            fechaInvalida: false,
            index: null,
            action: null,
            //  Descripcion: '',
            DescricionDiag: '',
            DescripcionPlan: '',
            DescripcionInterv: '',
            DescripcionEvol: '',
            FechaRegistroInter: '',
            FechaRegistroEvol: '',
               

            DescricionDiagList: [],
            DescripcionIntervList: [],
            // DescripcionEvol: [],
            DescripcionPlanList: [],
            DescripcionEvolList: [],

        }
    },
    computed: {
        ...mapState({
            triajeValoresNormales: state => state.repo.maestras.triajeValoresNormales,
        }),

        edadDias() {
            let tipoEdad = this.ingreso.IdTipoEdad
            let edad = this.isNull(this.ingreso.Edad) ? 0 : parseInt(this.ingreso.Edad)
            if (isNaN(edad)) edad = 0

            if (!this.isNull(tipoEdad)) {
                if (tipoEdad == 1) { //anios
                    return edad * 365
                }
                if (tipoEdad == 2) { //mes
                    return edad * 30
                }
                if (tipoEdad == 3) { //dias
                    return edad
                }
            }
            return 0
        },

        loadingForm() {
            return (this.loadingMeta || this.loading);
        },
    },

    methods: {
        getTodayDate() {
            const today = new Date();
            return new Date(today.getFullYear(), today.getMonth(), today.getDate());
        },
        formatDate(date) {
            return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
        },

        validofechaInterEdit(index) {
            // Referencia al elemento específico
            const item = this.DescripcionIntervList[index];

            // Usar Moment.js para manejar fechas
            if (item.hora !== "") {
                item.hora = '';
            }
            let fechaIngreso = moment(item.fecha, "YYYY-MM-DD");
            let fechaApertura = moment(this.form.FechaApertura, "YYYY-MM-DD");
            let fechaSistema = moment();

            console.log("Fecha de ingreso:", fechaIngreso.format("YYYY-MM-DD"));
            console.log("Fecha de apertura:", fechaApertura.format("YYYY-MM-DD"));
            console.log("Fecha del sistema:", fechaSistema.format("YYYY-MM-DD"));
            // Comparar fechas sin preocuparse por la hora o la zona horaria
            if (!fechaIngreso.isSameOrAfter(fechaApertura, 'day')) {
                item.fecha = '';
                console.log("La fecha de ingreso no es igual a la fecha de apertura.");
                this.$toast('error', 'La fecha de ingreso debe ser igual a la fecha de apertura.');
            } else if (fechaIngreso.isAfter(fechaSistema, 'day')) {
                item.fecha = '';
                console.log("La fecha de ingreso no debe ser mayor a la fecha del sistema.");
                this.$toast('error', 'La fecha de ingreso no debe ser mayor a la fecha del sistema.');
            } else {
                console.log("Las fechas son válidas.");
            }
        },
        validofechaEvoEdit(index) {
            // Referencia al elemento específico
            const item = this.DescripcionEvolList[index];

            // Usar Moment.js para manejar fechas
            if (item.hora !== "") {
                item.hora = '';
            }
            let fechaIngreso = moment(item.fecha, "YYYY-MM-DD");
            let fechaApertura = moment(this.form.FechaApertura, "YYYY-MM-DD");
            let fechaSistema = moment();

            console.log("Fecha de ingreso:", fechaIngreso.format("YYYY-MM-DD"));
            console.log("Fecha de apertura:", fechaApertura.format("YYYY-MM-DD"));
            console.log("Fecha del sistema:", fechaSistema.format("YYYY-MM-DD"));

            // Comparar fechas sin preocuparse por la hora o la zona horaria
            if (!fechaIngreso.isSameOrAfter(fechaApertura, 'day')) {
                item.fecha = '';
                console.log("La fecha de ingreso no es igual a la fecha de apertura.");
                this.$toast('error', 'La fecha de ingreso debe ser igual a la fecha de apertura.');
            } else if (fechaIngreso.isAfter(fechaSistema, 'day')) {
                item.fecha = '';
                console.log("La fecha de ingreso no debe ser mayor a la fecha del sistema.");
                this.$toast('error', 'La fecha de ingreso no debe ser mayor a la fecha del sistema.');
            } else {
                console.log("Las fechas son válidas.");
            }
        },
        validarhoraEdit(index) {
            // Referencia al elemento específico
            const item = this.DescripcionIntervList[index];

            // Construir las fechas y horas de apertura e ingreso
            let fechaApertura = moment(`${this.form.FechaApertura} ${this.form.horaapertura}`, "YYYY-MM-DD HH:mm");
            let fechaIngreso = moment(`${item.fecha} ${item.hora}`, "YYYY-MM-DD HH:mm");

            // Validación de las fechas y horas
            if (!fechaApertura.isValid() || !fechaIngreso.isValid()) {
                this.$toast('error', 'Por favor seleccione las fechas y horas correctamente.');
                item.hora = ''; // Ajustar el campo de hora del elemento actual
                return;
            }
            if (!fechaIngreso.isAfter(fechaApertura)) {
                this.$toast('error', 'La fecha y hora de ingreso debe ser posterior a la fecha y hora de apertura.');
                item.hora = ''; // Ajustar el campo de hora del elemento actual
                return;
            }
            console.log('Fecha y hora válidas');
            // Aquí puedes agregar el resto de tu lógica si las fechas y horas son válidas
        },
        validarhoraEvoEdit(index) {
            // Referencia al elemento específico
            const item = this.DescripcionEvolList[index];

            // Construir las fechas y horas de apertura e ingreso
            let fechaApertura = moment(`${this.form.FechaApertura} ${this.form.horaapertura}`, "YYYY-MM-DD HH:mm");
            let fechaIngreso = moment(`${item.fecha} ${item.hora}`, "YYYY-MM-DD HH:mm");

            // Validación de las fechas y horas
            if (!fechaApertura.isValid() || !fechaIngreso.isValid()) {
                this.$toast('error', 'Por favor seleccione las fechas y horas correctamente.');
                item.hora = ''; // Ajustar el campo de hora del elemento actual
                return;
            }
            if (!fechaIngreso.isAfter(fechaApertura)) {
                this.$toast('error', 'La fecha y hora de ingreso debe ser posterior a la fecha y hora de apertura.');
                item.hora = ''; // Ajustar el campo de hora del elemento actual
                return;
            }
            console.log('Fecha y hora válidas');
            // Aquí puedes agregar el resto de tu lógica si las fechas y horas son válidas
        },

        validofechaInter() {
            // Usar Moment.js para manejar fechas
            if (this.form.horaintervencion !== "") {
                this.form.horaintervencion = '';
            }
            let fechaIngreso = moment(this.form.FechaRegistroInter, "YYYY-MM-DD");
            let fechaApertura = moment(this.form.FechaApertura, "YYYY-MM-DD");
            let fechaSistema = moment();

            console.log("Fecha de ingreso:", fechaIngreso.format("YYYY-MM-DD"));
            console.log("Fecha de apertura:", fechaApertura.format("YYYY-MM-DD"));
            console.log("Fecha del sistema:", fechaSistema.format("YYYY-MM-DD"));
            // Comparar fechas sin preocuparse por la hora o la zona horaria
            if (!fechaIngreso.isSameOrAfter(fechaApertura, 'day')) {
                this.form.FechaRegistroInter = '';
                console.log("La fecha de ingreso no es igual a la fecha de apertura.");
                this.$toast('error', 'La fecha de ingreso debe ser igual a la fecha de apertura.');
            } else if (fechaIngreso.isAfter(fechaSistema, 'day')) {
                this.form.FechaRegistroInter = '';
                console.log("La fecha de ingreso no debe ser mayor a la fecha del sistema.");
                this.$toast('error', 'La fecha de ingreso no debe ser mayor a la fecha del sistema.');
            } else {
                console.log("Las fechas son válidas.");
            }
        },
        validofechaEvolu() {
            // Usar Moment.js para manejar fechas
            if (this.form.horaevaluacion !== "") {
                this.form.horaevaluacion = '';
            }

            let fechaIngreso = moment(this.form.FechaRegistroEvol, "YYYY-MM-DD");
            let fechaApertura = moment(this.form.FechaApertura, "YYYY-MM-DD");
            let fechaSistema = moment();

            console.log("Fecha de ingreso:", fechaIngreso.format("YYYY-MM-DD"));
            console.log("Fecha de apertura:", fechaApertura.format("YYYY-MM-DD"));
            console.log("Fecha del sistema:", fechaSistema.format("YYYY-MM-DD"));

            // Comparar fechas sin preocuparse por la hora o la zona horaria
            if (!fechaIngreso.isSameOrAfter(fechaApertura, 'day')) {
                this.form.FechaRegistroEvol = '';
                console.log("La fecha de ingreso no es igual a la fecha de apertura.");
                this.$toast('error', 'La fecha de ingreso debe ser igual a la fecha de apertura.');
            } else if (fechaIngreso.isAfter(fechaSistema, 'day')) {
                this.form.FechaRegistroEvol = '';
                console.log("La fecha de ingreso no debe ser mayor a la fecha del sistema.");
                this.$toast('error', 'La fecha de ingreso no debe ser mayor a la fecha del sistema.');
            } else {
                console.log("Las fechas son válidas.");
            }
        },

        validarhora() {
            let fechaApertura = moment(`${this.form.FechaApertura} ${this.form.horaapertura}`, "YYYY-MM-DD HH:mm");
            let fechaIngreso = moment(`${this.form.FechaRegistroInter} ${this.form.horaintervencion}`, "YYYY-MM-DD HH:mm");
            let fechaActual = moment(); // Obtiene la fecha y hora actual del sistema

            if (!fechaApertura.isValid() || !fechaIngreso.isValid()) {
                this.$toast('error', 'Por favor seleccione las fechas y horas correctamente.');
                this.form.horaintervencion = '';
                return;
            }
            // if (!fechaIngreso.isAfter(fechaApertura)) {
            //     this.$toast('error', 'La fecha y hora de ingreso debe ser posterior a la fecha y hora de apertura.');
            //     this.form.horaintervencion = '';
            //     return;
            // }
                 if (!fechaIngreso.isSameOrAfter(fechaApertura)) {
                this.$toast('error', 'La fecha y hora de ingreso debe ser posterior a la fecha y hora de apertura.');
                this.form.horaintervencion = '';
                return;
            }
            
            if (fechaIngreso.isAfter(fechaActual)) {
                this.$toast('error', 'La fecha y hora de ingreso no deben ser mayores a la fecha y hora actual.');
                this.form.horaintervencion = '';
                return;
            }
            console.log('Fecha y hora válidas');
            // Aquí puedes agregar el resto de tu lógica si las fechas y horas son válidas
        },
        validarhoraEvolucion() {
            let fechaApertura = moment(`${this.form.FechaApertura} ${this.form.horaapertura}`, "YYYY-MM-DD HH:mm");
            let fechaIngreso = moment(`${this.form.FechaRegistroEvol} ${this.form.horaevaluacion}`, "YYYY-MM-DD HH:mm");
            let fechaActual = moment(); // Obtiene la fecha y hora actual del sistema

            if (!fechaApertura.isValid() || !fechaIngreso.isValid()) {
                this.$toast('error', 'Por favor seleccione las fechas y horas correctamente.');
                this.form.horaevaluacion = '';
                return;
            }
            // if (!fechaIngreso.isAfter(fechaApertura)) {
            //     this.$toast('error', 'La fecha y hora de ingreso debe ser posterior a la fecha y hora de apertura.');
            //     this.form.horaevaluacion = '';
            //     return;
            // }
               if (!fechaIngreso.isSameOrAfter(fechaApertura)) {
                this.$toast('error', 'La fecha y hora de ingreso debe ser posterior a la fecha y hora de apertura.');
                this.form.horaevaluacion = '';
                return;
            }
            if (fechaIngreso.isAfter(fechaActual)) {
                this.$toast('error', 'La fecha y hora de ingreso no deben ser mayores a la fecha y hora actual.');
                this.form.horaevaluacion = '';
                return;
            }
            console.log('Fecha y hora válidas');
            // Aquí puedes agregar el resto de tu lógica si las fechas y horas son válidas

        },

        obtenghoraactual() {
            let ahora = new Date();

            let horas = ahora.getHours();
            let minutos = ahora.getMinutes();

            if (horas < 10) {
                horas = '0' + horas;
            }
            if (minutos < 10) {
                minutos = '0' + minutos;
            }
            let horaActual = horas + ':' + minutos;
            return horaActual;
        },

        validohora() {
            let horaval = this.form.HoraApertura; //obtengo lo que escribo de la hora
            if (horaval != this.obtenghoraactual()) { //valido que no se ingrese la fecha diferente a la del sistema
                this.form.HoraApertura = this.obtenghoraactual();
            };
        },
        validohoraInter() {
            let horavalin = this.form.horaintervencion; //obtengo lo que escribo de la hora
            if (horavalin != this.obtenghoraactual()) { //valido que no se ingrese la fecha diferente a la del sistema
                this.form.horaintervencion = this.obtenghoraactual();
            };
        },
        validohoraEv() {
            let horavalevo = this.form.horaevaluacion; //obtengo lo que escribo de la hora
            if (horavalevo != this.obtenghoraactual()) { //valido que no se ingrese la fecha diferente a la del sistema
                this.form.horaevaluacion = this.obtenghoraactual();
            };
        },
       

        clearFilter() {
            this.form.reset();
            this.getData();
        },

        async cerrarnotaenfermeria() {
            console.log('Holacerrar')
            console.log('DescripcionEvol:', this.form.DatosSubjetivos);
            if (!this.form.DatosSubjetivos) {
                this.$toast('error', 'Registrar Datos Subjetivos');
                return; // Detiene la ejecución si no se ha ingresado DescripcionEvol
            }
            this.$emit('click:crud', {
                action: 'cerrarnota',
                item: this.currentItem,
                index: this.currentIndex,
                mensaje: 'Desea cerrar una nota de enfermería del paciente'
            })
            this.close()
        },
        convertirFecha(fecha) {
            const fechaObj = new Date(fecha);
            const año = fechaObj.getFullYear();
            const mes = ('0' + (fechaObj.getMonth() + 1)).slice(-2);
            const dia = ('0' + fechaObj.getDate()).slice(-2);
            return `${año}-${mes}-${dia}`;
        },
        convertirHora(fechaHoraCompleta) {

            let momento = moment(fechaHoraCompleta);
            return momento.format("HH:mm");
        },
        addRegSanitario(tipo) {
            console.log('tipotipo===>', tipo)

            if (tipo == 'subjetivos') {
                this.saveSubjetivo();
            }
            if (tipo == 'objetivos') {
                this.saveobjetivos();
            }
            if (tipo == 'analisis') {
                this.saveAnalisis();
            }
            if (tipo == 'plan') {
                this.savePlan();
            }
            if (tipo == 'intervenciones') {
                this.saveIntervenciones();
            }
            if (tipo == 'evolucion') {
                this.saveEvoluciones();
            }
            // console.log(`Registro exitoso: ${type}`);
        },
        editDescripcion(tipo, item) {
            console.log('tipotipoeditar===>', tipo)
            console.log('itemeditar===>', item)

            if (tipo == 'evolucion') {
                this.editarEvoluciones(item);
            }
            if (tipo == 'intervencion') {
                this.editarIntervenciones(item);
            }
            if (tipo == 'plan') {
                this.editarPlanes(item);
            }
            if (tipo == 'analisis') {
                this.editarAnalisis(item);
            }
        },
        removeDescripcion(tipo, item) {
            console.log('tipotipo===>', tipo)
            console.log('item===>', item)

            if (tipo == 'analisis') {
                this.removeAnalisis(item);
            }
            if (tipo == 'plan') {
                this.removePlan(item);
            }
            if (tipo == 'intervencion') {
                this.removeIntervencion(item);
            }
            if (tipo == 'evaluacion') {
                this.removeEvaluacion(item);
            }
        },


        async editarIntervenciones(item) {
            // console.log('editointervenciones', item)

            if (item.descripcion && item.fecha && item.idnota) {
                let data = {
                    idnota: item.idnota,
                    descripcion: item.descripcion,
                    fecha: item.fecha,
                    // hora: item.horaintervencion,
                    hora: item.hora,
                    idnotaintervencion: item.idnotaintervencion

                };
                await axios.post(`/enfermeria/saveupdateEnfNotasIntervenciones`, data)
                    .then(response => {
                        console.log('responseresponseresponseeditar===>', response); // Puedes imprimir la respuesta del servidor en la consola
                        if (response.data.msms == 'success') {
                            this.$toast('success', 'Nota del paciente editado!')
                            this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                            // Actualizamos la entrada en la lista de descripciones y fechas
                            let index = this.DescripcionIntervList.findIndex(item => item.idnota === idnota);
                            if (index !== -1) {
                                this.DescripcionIntervList[index] = { fecha: fecha, descripcion: detalle, idnota: idnota, hora: hora };
                            }
                            this.DescripcionInterv = '';
                            this.FechaRegistroInter = '';
                            this.horaintervencion = '';
                        }
                    })
                    .catch(error => {
                        // Manejar errores en la solicitud
                        console.error('Error al editar detalle:', error);
                    });
            }
        },
        async editarPlanes(item) {
            if (item.descripcion && item.idnota) {
                let data = {
                    idnota: item.idnota,
                    descripcion: item.descripcion,
                    idnotaplan: item.idnotaplan
                };
                await axios.post(`/enfermeria/saveupdateEnfNotasPlanes`, data)
                    .then(response => {
                        console.log('responseresponseresponse===>', response); // Puedes imprimir la respuesta del servidor en la consola
                        if (response.data.msms == 'success') {
                            this.$toast('success', 'Nota del paciente editado!')
                            this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                            // Actualizamos la entrada en la lista de descripciones y fechas
                            let index = this.DescripcionEvolList.findIndex(item => item.idnota === idnota);
                            if (index !== -1) {
                                this.DescripcionEvolList[index] = { fecha: fecha, descripcion: detalle, idnota: idnota };
                            }
                            this.DescripcionEvol = '';
                            // this.FechaRegistroEvol = '';
                        }
                    })
                    .catch(error => {
                        // Manejar errores en la solicitud
                        console.error('Error al editar detalle:', error);
                    });
            }
        },
        async editarAnalisis(item) {
            if (item.descripcion && item.idnota) {
                let data = {
                    idnota: item.idnota,
                    descripcion: item.descripcion,
                    idnotadiagnostico: item.idnotadiagnostico
                };
                await axios.post(`/enfermeria/saveupdateEnfNotasDiagnosti`, data)
                    .then(response => {
                        console.log('responseresponseresponse===>', response); // Puedes imprimir la respuesta del servidor en la consola
                        if (response.data.msms === 'success') {
                            this.$toast('success', 'Nota del paciente editado!')
                            this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                            // Actualizamos la entrada en la lista de descripciones y fechas
                            let index = this.DescricionDiagList.findIndex(diag => diag.idnotadiagnostico === item.idnotadiagnostico);
                            if (index !== -1) {
                                this.$set(this.DescricionDiagList, index, {
                                    cont: this.DescricionDiagList[index].cont,
                                    descripcion: data.descripcion,
                                    idnota: data.idnota,
                                    idnotadiagnostico: data.idnotadiagnostico

                                });
                            }
                            this.form.DescricionDiag = '';
                            // this.descripcionAnalisis = '';  // Limpiar el campo de descripción
                        }
                    })
                    .catch(error => {
                        // Manejar errores en la solicitud
                        console.error('Error al editar detalle:', error);
                    });
            }
        },

        async removeAnalisis(item) {
            // Check if the item has a valid idnotadiagnostico property
            if (typeof item.idnotadiagnostico === 'undefined' || item.idnotadiagnostico === null) {
                alert('error');
                return; // Exit the function if idnotadiagnostico is not valid
            }

            let data = {
                idnotadiagnostico: item.idnotadiagnostico
            };
            console.log('Data to be sent:', data); // Log the data to be sent
            try {
                let response = await axios.post(`/enfermeria/destroyAnalisis`, data);
                console.log('Response from server:', response); // Log the server response
                let rpta = response.data;
                this.$toast('success', 'Datos Eliminados Correctamente!')
                this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                console.log('Response data:', rpta); // Log the response data
                console.log('Response status:', rpta.response); // Log the specific response status
                let elemenoanalisis = this.DescricionDiagList;
                // Find the index of the item to remove
                let index = elemenoanalisis.findIndex(el => el.idnotadiagnostico === item.idnotadiagnostico);
                if (index !== -1) {
                    elemenoanalisis.splice(index, 1); // Remove the item at the found index
                }
                // Clear the fields or reset the state here
                this.clearFields(item);
            } catch (error) {
                console.error('Error while deleting the record:', error);
            }
        },
        async removePlan(item) {

            let data = {
                idnotaplan: item.idnotaplan
            };
            console.log('Data to be sent:', data); // Log the data to be sent
            try {
                let response = await axios.post(`/enfermeria/destroyPlan`, data);
                console.log('Response from server:', response); // Log the server response
                let rpta = response.data;
                this.$toast('success', 'Datos Eliminados Correctamente!')
                this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                console.log('Response data:', rpta); // Log the response data
                console.log('Response status:', rpta.response); // Log the specific response status
                let elemenoanalisis = this.DescripcionPlanList;
                // Find the index of the item to remove
                let index = elemenoanalisis.findIndex(el => el.idnotaplan === item.idnotaplan);
                if (index !== -1) {
                    elemenoanalisis.splice(index, 1); // Remove the item at the found index
                }
                // Clear the fields or reset the state here
                this.clearFields(item);
            } catch (error) {
                console.error('Error while deleting the record:', error);
            }
        },
        async removeIntervencion(item) {

            let data = {
                idnotaintervencion: item.idnotaintervencion
            };
            console.log('Data to be sent:', data); // Log the data to be sent
            try {
                let response = await axios.post(`/enfermeria/destroyIntervencion`, data);
                console.log('Response from server:', response); // Log the server response
                let rpta = response.data;
                this.$toast('success', 'Datos Eliminados Correctamente!')
                this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                console.log('Response data:', rpta); // Log the response data
                console.log('Response status:', rpta.response); // Log the specific response status
                let elemenoanalisis = this.DescripcionIntervList;
                // Find the index of the item to remove
                let index = elemenoanalisis.findIndex(el => el.idnotaintervencion === item.idnotaintervencion);
                if (index !== -1) {
                    elemenoanalisis.splice(index, 1); // Remove the item at the found index
                }
                // Clear the fields or reset the state here
                this.clearFields(item);
            } catch (error) {
                console.error('Error while deleting the record:', error);
            }
        },
   


        clearFields(item) {
            // Clear or reset the necessary fields
            item.idnotadiagnostico = null;
            item.idnotaplan = null;
            item.idnotaintervencion = null;
            item.idnotaevalucion = null;

            // If there are other fields to clear, add them here
            console.log('Fields have been cleared'); // Log that the fields have been cleared
        },

        async removeEvaluacion(item) {
            let data = {
                idnotaevalucion: item.idnotaevalucion
            };
            console.log('Data to be sent:', data); // Log the data to be sent
            try {
                let response = await axios.post(`/enfermeria/destroyEvalucion`, data);
                console.log('Response from server:', response); // Log the server response
                let rpta = response.data;
                this.$toast('success', 'Datos Eliminados Correctamente!')
                this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                console.log('Response data:', rpta); // Log the response data
                console.log('Response status:', rpta.response); // Log the specific response status
                let elemenoanalisis = this.DescripcionEvolList;
                // Find the index of the item to remove
                let index = elemenoanalisis.findIndex(el => el.idnotaevalucion === item.idnotaevalucion);
                if (index !== -1) {
                    elemenoanalisis.splice(index, 1); // Remove the item at the found index
                }
                // Clear the fields or reset the state here
                this.clearFields(item);
            } catch (error) {
                console.error('Error while deleting the record:', error);
            }
        },
        async editarEvoluciones(item) {
            if (item.descripcion && item.fecha && item.idnota) {
                let data = {
                    idnota: item.idnota,
                    descripcion: item.descripcion,
                    fecha: item.fecha,
                    hora: item.hora,
                    idnotaevalucion: item.idnotaevalucion
                };
                await axios.post(`/enfermeria/saveupdateEnfNotasEvaluaciones`, data)
                    .then(response => {
                        console.log('responseresponseresponse===>', response); // Puedes imprimir la respuesta del servidor en la consola
                        if (response.data.msms == 'success') {
                            this.$toast('success', 'Nota del paciente editado!')
                            this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                            // Actualizamos la entrada en la lista de descripciones y fechas
                            let index = this.DescripcionEvolList.findIndex(item => item.idnota === idnota);
                            if (index !== -1) {
                                this.DescripcionEvolList[index] = { fecha: fecha, descripcion: detalle, idnota: idnota, hora: hora };
                            }
                            this.DescripcionEvol = '';
                            this.FechaRegistroEvol = '';
                            this.horaevaluacion = '';
                        }
                    })
                    .catch(error => {
                        // Manejar errores en la solicitud
                        console.error('Error al editar detalle:', error);
                    });
            }
        },
       
        async saveEvoluciones() {
            let detalle = this.form.DescripcionEvol;
            let fecha = this.form.FechaRegistroEvol;
            let idnota = this.form.IdNota;
            let hora = this.form.horaevaluacion;
            if (!hora) {
                this.$toast('error', 'La hora de evolución es obligatoria');
                return;
            }
            if (detalle && fecha) {
                let data = {
                    'idnota': idnota,
                    'detalle': detalle,
                    'fecha': fecha,
                    'hora': hora,
                    'idnotaevaluacionn': ''
                };
                axios.post(`/enfermeria/saveupdateEnfNotasEvaluacion`, data)
                    .then(response => {
                        console.log('responseresponseresponse===>', response); // Puedes imprimir la respuesta del servidor en la consola
                        if (response.data.msms == 'success') {
                            this.DescripcionEvolList.push({ fecha: fecha, descripcion: detalle, hora: hora, cont: this.contanalisis++, idnotaevalucion: response.data.id });
                            this.sortIntervenciones();
                            this.$toast('success', 'Nota del paciente agregada!')
                            this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                            this.$nextTick(() => {
                                this.form.DescripcionEvol = '';
                                // this.form.FechaRegistroEvol = '';
                                this.form.horaevaluacion = '';
                            });
                        }
                    })
                    .catch(error => {
                        // Manejar errores en la solicitud
                        console.error('Error al eliminar detalle:', error);
                    });
            }
        },

     
        async saveIntervenciones() {
            let detalle = this.form.DescripcionInterv;
            let fecha = this.form.FechaRegistroInter;
            let hora = this.form.horaintervencion;
            let idnota = this.form.IdNota;
            // Validar que la hora no esté vacía
            if (!hora) {
                this.$toast('error', 'La hora de intervención es obligatoria');
                return;
            }
            if (detalle && fecha) {
                let data = {
                    'idnota': idnota,
                    'detalle': detalle,
                    'fecha': fecha,
                    'hora': hora,
                    'idnotaintervencionn': ''
                };
                axios.post(`/enfermeria/saveupdateEnfNotasIntervencion`,data)
                    .then(response => {
                        console.log('responseresponseresponse===>', response); // Puedes imprimir la respuesta del servidor en la consola
                        if (response.data.msms == 'success') {
                            this.DescripcionIntervList.push({ fecha: fecha, descripcion: detalle, hora: hora, cont: this.contanalisis++, idnotaintervencion: response.data.id });
                               // Ordenar las intervenciones después de agregar una nueva
                            this.sortIntervenciones();

                            this.$toast('success', 'Nota del paciente agregada!')
                            this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                            this.$nextTick(() => {
                                this.form.DescripcionInterv = '';
                                // this.form.FechaRegistroInter = '';
                                this.form.horaintervencion = '';
                            });
                        }
                    })
                    .catch(error => {
                        // Manejar errores en la solicitud
                        console.error('Error al eliminar detalle:', error);
                    });
            }
        },

        async savePlan() {
            let detalle = this.form.DescripcionPlan;
            let idnota = this.form.IdNota;
            // let idnotaplann = this.form.IdNotaPlan;
            if (detalle) {
                let data = {
                    'idnota': idnota,
                    'detalle': detalle,
                    // 'idnotaplann': idnotaplann
                    'idnotaplann': ''
                };
                axios.post(`/enfermeria/saveupdateEnfNotasPlan`,data)
                    .then(response => {
                        console.log('responseresponseresponse===>', response); // Puedes imprimir la respuesta del servidor en la consola
                        if (response.data.msms == 'success') {
                            this.DescripcionPlanList.push({ descripcion: detalle, cont: this.contanalisis++, idnotaplan: response.data.id });
                            this.$toast('success', 'Nota del paciente agregada!')
                            this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                            this.$nextTick(() => {
                                this.form.DescripcionPlan = '';// Limpiar el campo DescripcionDiag en el formulario
                            });
                        }
                    })
                    .catch(error => {
                        // Manejar errores en la solicitud
                        console.error('Error al eliminar detalle:', error);
                    });
            }
        },
    
        async saveAnalisis() {
            let detalle = this.form.DescricionDiag;
            let idnota = this.form.IdNota;
            let ididnotadiagnostico = this.form.IdNotaDiagnostico;

            if (detalle) {
                let data = {
                    idnota: idnota,
                    detalle: detalle,
                    ididnotadiagnostico: ididnotadiagnostico
                };

                try {
                    let response = await axios.post(`/enfermeria/saveupdateEnfNotasDiagnosticos`, data);

                    console.log('Respuesta del servidor:', response); // Puedes imprimir la respuesta del servidor en la consola

                    if (response.data.msms === 'success') {
                        this.DescricionDiagList.push({
                            descripcion: detalle,
                            cont: this.contanalisis++,
                            idnotadiagnostico: response.data.id
                        });

                        this.$toast('success', 'Nota del paciente agregada!');
                        this.$emit('submited', { action: this.action, item: data, index: this.index });

                        this.$nextTick(() => {
                            this.form.DescricionDiag = ''; // Limpiar el campo DescripcionDiag en el formulario
                        });
                    }
                } catch (error) {
                    // Manejar errores en la solicitud
                    console.error('Error al guardar análisis:', error);
                }
            }
        },

        async saveSubjetivo() {
            // let txtDatosSubjetivos = this.form.DatosSubjetivos;
            let txtDatosSubjetivos = this.form.DatosSubjetivos;
            let idnota = this.form.IdNota;
            let campo = 'DatosSubjetivos';
            console.log('datossubjetivos', txtDatosSubjetivos)
            try {
                let response = await axios.post(`/enfermeria/actualizar_notas_null/${idnota}`,
                    {
                        DatosSubjetivos: txtDatosSubjetivos,
                        campo: campo
                    }
                );
                console.log('responseresponseresponse===>', response); // Puedes imprimir la respuesta del servidor en la consola

                (response.data.msms == 'success')
                // Emitir el evento submited con los datos necesarios
                this.$toast('success', 'Datos Subjetivos Registrado!')
                this.$emit('submited', { action: this.action, item: { idnota, txtDatosSubjetivos }, index: this.index });
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        async saveobjetivos() {
            // let txtDatosSubjetivos = this.form.DatosSubjetivos;
            let txtDatosObjetivos = this.form.DatosObjetivos;
            let idnota = this.form.IdNota;
            let campo = 'DatosObjetivos';
            // console.log('DatosObjetivos', txtDatosObjetivos)
            try {
                let response = await axios.post(`/enfermeria/actualizar_notasdatossubjetivos_null/${idnota}`,
                    {
                        DatosObjetivos: txtDatosObjetivos,
                        campo: campo
                    }
                );
                console.log('responseresponseresponse===>', response); // Puedes imprimir la respuesta del servidor en la consola

                (response.data.msms == 'success')
                // Emitir el evento submited con los datos necesarios
                this.$toast('success', 'Datos Subjetivos Registrado!')
                this.$emit('submited', { action: this.action, item: { idnota, txtDatosObjetivos }, index: this.index });
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        sortIntervenciones() {
            // Método para ordenar de la más reciente a la más antigua
            this.DescripcionIntervList.sort((a, b) => {
                const dateA = new Date(`${a.fecha}T${a.hora}`);
                const dateB = new Date(`${b.fecha}T${b.hora}`);
                return dateB - dateA; // Orden descendente (de más reciente a más antigua)
            });
        },
        sortEvoluciones() {
            // Método para ordenar de la más reciente a la más antigua
            this.DescripcionEvolList.sort((a, b) => {
                const dateA = new Date(`${a.fecha}T${a.hora}`);
                const dateB = new Date(`${b.fecha}T${b.hora}`);
                return dateB - dateA; // Orden descendente (de más reciente a más antigua)
            });
            },

        async open2({ action = 'create', item = null, index = null, mensaje }) {
            this.currentAction = action;
            this.currentItem = item;
            this.currentIndex = index;
            this.currentMessage = mensaje;
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            if (action === 'edit') {
                this.validarbtnvereditar = true
            } else {
                this.validarbtnvereditar = false
            }

            console.log('editoooooo==>', item)
            this.form.FechaApertura = item.FechaApertura
            this.form.DatosSubjetivos = item.DatosSubjetivos;
            this.form.DatosObjetivos = item.DatosObjetivos;
            this.form.IdNota = item.IdNota;
            // Datos de la Tabla EnfNotasEvaluaciones
            this.DescripcionEvolList = [];
            // Recorremos las evaluaciones y agregamos las descripciones al array
            item.notaEvaluacion.forEach(ev => {
                this.contanalisis++;
                this.DescripcionEvolList.push({
                    cont: this.contanalisis - 1,
                    fecha: this.convertirFecha(ev.FechaRegistro) || '',
                    hora: this.convertirHora(ev.FechaRegistro) || '',
                    descripcion: ev.Descripcion || '',
                    idnota: ev.IdNota || '',
                    idnotaevalucion: ev.IdNotaEvalucion || '',
                    combined: `${ev.FechaRegistro || ''} - ${ev.Descripcion || ''}`
                });
            });
            // Datos de la Tabla EnfNotasIntervenciones
            this.DescripcionIntervList = [];
            // Recorremos las evaluaciones y agregamos las descripciones al array
            item.notaIntervencion.forEach(inter => {
                // this.cont++;
                this.contanalisis++;
                this.DescripcionIntervList.push({
                    cont: this.contanalisis - 1,
                    // cont: this.cont,
                    fecha: this.convertirFecha(inter.FechaRegistro) || '',
                    hora: this.convertirHora(inter.FechaRegistro) || '',
                    descripcion: inter.Descripcion || '',
                    idnota: inter.IdNota || '',
                    idnotaintervencion: inter.IdNotaIntervencion || '',
                    combined: `${inter.FechaRegistro || ''} - ${inter.Descripcion || ''}`
                });
            });

            this.DescripcionPlanList = [];
            item.notaPlan.forEach(plan => {
                this.contanalisis++;
                this.DescripcionPlanList.push({
                    cont: this.contanalisis - 1,
                    descripcion: plan.Descripcion || '',
                    idnota: plan.IdNota || '',
                    idnotaplan: plan.IdNotaPlan || ''
                });
            });
            this.DescricionDiagList = [];
            item.notaDiagnostico.forEach(diag => {
                this.contanalisis++;
                this.DescricionDiagList.push({
                    cont: this.contanalisis - 1,
                    descripcion: diag.Descripcion || '',
                    idnota: diag.IdNota || '',
                    idnotadiagnostico: diag.IdNotaDiagnostico || ''
                });
            });
            this.form.horaintervencion = this.obtenghoraactual();
            this.form.horaevaluacion = this.obtenghoraactual();

            this.validofechaaperturaintervenciones();
            this.validofechaaperturaevolucion();
            this.sortIntervenciones();
            this.sortEvoluciones();
            
        },

        validofechaaperturaintervenciones() {
            const dateTimeString = this.form.FechaApertura;
            // Divide la cadena en dos partes: fecha y hora
            const [date, time] = dateTimeString.split(' ');
            // Divide la hora para obtener solo horas y minutos
            const [hour, minute] = time.split(':');
            // Concatenar la hora y minuto de nuevo
            const timeWithoutSeconds = `${hour}:${minute}`;
            this.dateintervencion = date;
            this.horaintervencion = timeWithoutSeconds;
            console.log('fecha', dateTimeString)
        },
        validofechaaperturaevolucion() {
            const dateTimeString = this.form.FechaApertura;
            // Divide la cadena en dos partes: fecha y hora
            const [date, time] = dateTimeString.split(' ');
            // Divide la hora para obtener solo horas y minutos
            const [hour, minute] = time.split(':');
            // Concatenar la hora y minuto de nuevo
            const timeWithoutSeconds = `${hour}:${minute}`;
            this.dateevolucion = date;
            this.horaevaluacion = timeWithoutSeconds;
            console.log('fecha', dateTimeString)
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
            this.ingreso = {}
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdNota}`
                const { data } = await this.form.submit(method, url)
                // return
                if (this.action == 'create') {
                    this.$toast('success', 'Signos Vitales Registrados!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'edit') {
                    this.$toast('success', 'Signos Vitales Actualizados!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'delete') {
                    this.$toast('info', 'Signos Vitales Eliminados!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.index })
                }
                this.$emit('submited', { item: data.data })
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    },
}

</script>

<style scoped>
.reg-sanitario-item {
    display: flex;
    align-items: center;
    /* Vertically align content */
    grid-template-columns: 1fr auto auto;
    /* Define column widths */
}

.reg-sanitario-item v-label {
    font-family: monospace;
    /* Fixed-width font for consistent spacing */
    display: inline-block;

    &::after {
        content: "-";
        margin-left: 0.3em;
        /* Adjust spacing as needed */
        display: none;
        /* Initially hidden */
    }
    &::after {
        display: inline-block;
    }
    &:nth-child(3n)::after {
        display: none;
    }
}

.contenedor-flex {
    display: flex;
    /* Opcional: agrega espacio entre elementos */
    justify-content: space-around;
    /* Distribuye con espacio alrededor */
    align-items: center;
    /* Alinea verticalmente al centro */
}

.fecha {
    margin-right: 83px;
    /* Ajusta el valor según necesites */
}

.descripcion {
    margin-left: 83px;
    /* Ajusta el valor según necesites */
}

.fechaEva {
    margin-right: 83px;
    /* Ajusta el valor según necesites */
}

.descripcionEva {
    margin-left: 83px;
    /* Ajusta el valor según necesites */
}

.descripcionAnalisis {
    margin-left: 8px;
    /* Ajusta el valor según necesites */
}

.fecha-field {
    width: 150px;
    /* Ajusta este valor según sea necesario */
    flex-shrink: 0;
    
   
}

.descripcion-field {
    flex-grow: 1;
    margin-left: 0;

}

.v-input__control {
    margin: 0 !important;
    /* Asegura que no haya márgenes adicionales */
}

.v-input__slot {
    margin: 0 !important;
    /* Asegura que no haya márgenes adicionales */
    padding: 0 !important;
    /* Asegura que no haya padding adicional */
    align-items: center;
    /* Centra verticalmente el contenido del input */
}

.v-text-field__details {
    display: none;
    /* Oculta los detalles para evitar desalineaciones */
}

.flash {
    animation: flash-animation 1s infinite;
}

/* Estilo base para todas las pestañas */
.nav-tabs .nav-item .nav-link {
    background-color: #f8b4c3;
    /* Color rosa bebé */
    color: #ffffff;
    /* Color blanco para el texto */
    border: 1px solid #ffffff;
    /* Borde blanco */
    border-bottom-color: transparent;
    /* Para evitar doble línea inferior */
    border-radius: 0;
    /* Opcional: quita bordes redondeados */
    padding: 10px 20px;
    /* Espaciado interno */
    box-shadow: 0px 3px 3px rgba(0, 0, 0, 0.1);
    /* Sombra suave */
}

/* Estilo para pestaña activa */
.nav-tabs .nav-item .nav-link.active {
    background-color: #ffffff;
    /* Color de fondo blanco */
    color: #f8b4c3;
    /* Color rosa bebé para el texto */
    border: 1px solid #ffffff;
    /* Borde blanco */
    border-bottom-color: transparent;
    /* Para evitar doble línea inferior */
    box-shadow: 0px 6px 6px rgba(0, 0, 0, 0.1);
    /* Sombra más pronunciada */
}

@keyframes flash-animation {

    0%,
    100% {
        opacity: 1;
    }

    50% {
        opacity: 0;
    }
}
</style>
