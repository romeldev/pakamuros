<template>
    <v-dialog
      v-model="dialog"
      width="700"
      scrollable
      persistent    
      :fullscreen="$vuetify.breakpoint.smAndDown"
    >
      <v-card :loading="loading">
        <v-card-title>
          <v-icon left v-if="icon">{{ icon }}</v-icon>
          {{ title }}
  
          <v-spacer></v-spacer>
          <v-btn icon @click="close()">
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-card-text>
          <br />
        
          <v-row>
            <!-- Nombre -->
            <v-col cols="6" md="8">
              <v-text-field
                dense
                outlined
                type="text"
                :label="'Nombre'"
                v-model="form.Nombre"
                hide-details="auto"
                :error="form.errors.has('Nombre')"
                :error-messages="form.errors.get('Nombre')" 
              ></v-text-field>
            </v-col>
            <v-col cols="6" md="8">
                  <v-btn @click="addAll" color="primary"><v-col><v-row>Agregar</v-row></v-col></v-btn>
            </v-col>  
          </v-row>
          
          <v-row>
          </v-row>

          <v-row>
            <v-col class="d-flex" cols="12" md="12">
              <v-select
                  :loading="loadingMeta"
                  :items="meta.nombreHospital"
                  v-model="form.Nombre"
                  hide-details="auto"
                  :error="form.errors.has('Nombre')"
                  :error-messages="form.errors.get('Nombre')"
                  label="Nombres Departamentos"
                  dense
                  outlined
              >
              </v-select>
            </v-col>
          </v-row> 
        
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn
            color="primary"
            @click="onSubmit()"
            v-if="action == 'create'"
            :loading="saving"
            :disabled="loadingForm"
            >Guardar</v-btn
          >
          <v-btn
            color="success"
            @click="onSubmit()"
            v-if="action == 'edit'"
            :loading="saving"
            :disabled="loadingForm"
            >Actualizar</v-btn
          >
          <v-btn
            color="error"
            @click="onSubmit()"
            v-if="action == 'delete'"
            :loading="saving"
            :disabled="loadingForm"
            >Eliminar</v-btn
          >
        </v-card-actions>
      </v-card>
    </v-dialog>
  </template>
  
  <script>
 
  
  export default {
    data() {
      return {
        icon: "mdi-clipboard-check",
        title: "Gestión - Departamentos",
        dialog: false,
        saving: false,
        loading: false,
        loadingForm: false,     
        form: new Form({
          IdDepartamento: null,
          Nombre: null

        }),
        meta: {
          //TipoSubsector: [],       
          nombreHospital:[],
         
        },
        loadingMeta: false,
        loadedMeta: false,
        action: null,
        provincias_new:[],
        distritos_new:[]
      };
    },
  
    methods: {
      async open({ action = "create", item = null }) {
        this.form.clear();
        this.form.reset();
        this.dialog = true;
        this.action = action;
        
        
         if(!this.loadedMeta) this.getMeta()
              if(action!='create'){
                  try{                    
                      this.loading=true;
                      const itemTemp=  JSON.parse(JSON.stringify(item));
                      // console.log(itemTemp);
                      this.form.fill(itemTemp);
                      this.form.Nombre = itemTemp.Nombre
                      // this.form.Nombre = itemTemp.nombreHospital
            
                      //console.log(this.form);
                  }catch(error){
                      this.toast('error', 'No se pudo recuperar la informacion de turnos.')
                  }finally{
                      this.loading=false
                  }
              }
      },
    //   created() {
    //     this.getResources();
    // },

          // addAll() {
          //       // Agregar el valor del campo de texto al campo de selección
          //       this.meta.nombreHospital.push(this.form.Nombre);
          //       // Limpiar el campo de texto después de agregar
          //       this.form.Nombre = '';
          //   },
                addAll() {
                    // Verificar si el campo de texto no está vacío antes de agregarlo al arreglo
                    if (this.form.Nombre.trim() !== '') {
                        // Agregar el valor del campo de texto al campo de selección
                        this.meta.nombreHospital.push(this.form.Nombre);
                        
                        // Asignar el valor del campo de texto al campo Nombre
                        this.form.Nombre = this.form.Nombre.trim();
                    } else {
                        // Mostrar un mensaje de error o realizar alguna acción si el campo está vacío
                        console.log('El campo Nombre está vacío');
                    }
                },

           async save() {
                try {
                    // Realiza las operaciones de guardado aquí
                    await axios.post('/guardar-departamento', {
                        Nombre: this.form.Nombre, // Guarda el nombre del campo de texto
                        // Aquí puedes agregar otros campos que necesites guardar
                        // Por ejemplo, puedes usar meta.nombreHospital para guardar los nombres seleccionados
                        NombresHospital: this.meta.nombreHospital
                    });

                    // Muestra un mensaje de éxito
                    this.toast('success', 'El departamento se guardó correctamente.');
                } catch (error) {
                    // Muestra un mensaje de error si ocurre algún problema durante el guardado
                    this.toast('error', 'Hubo un error al guardar el departamento.');
                } finally {
                    // Cierra el diálogo después de guardar
                    this.close();
                }
            },
        

     
  
      close() {
        this.form.clear();
        this.form.reset();
        this.action = null;
        this.item = null;
        this.dialog = false;
     
      },   
  
      async onSubmit() {
        // console.log('envio--->',this.form);
        //    return;
        try {
          this.saving = true;
          this.form.clear();
  
          const method =
            this.action == "edit"
              ? "PUT"
              : this.action == "delete"
              ? "DELETE"
              : "POST";
          const url =
            method == "POST"
              ? `/common/departamentos`
              : `/common/departamentos/${this.form.IdDepartamento}`;
          const { data } = await this.form.submit(method, url);
  
          // return
  
          if (this.action == "create") {
            this.$toast("success", "Departamento Registrado!");
            this.$emit("submited", {
              action: this.action,
              item: data.data,
              index: this.index,
            });
          } else if (this.action == "edit") {
            this.$toast("success", "Departamento Actualizado!");
            this.$emit("submited", {
              action: this.action,
              item: data.data,
              index: this.index,
            });
          } else if (this.action == "delete") {
            this.$toast("info", "Departamento Eliminado!");
            this.$emit("submited", {
              action: this.action,
              item: this.form.data(),
              index: this.index,
            });
          }
          this.closeForm();
        } catch (error) {
          if (error.response && error.response.status != 422) {
            this.$toast("error", error.message);
          }
        } finally {
          this.saving = false;
        }
      },
  
      closeForm(){
              this.form.clear()
              this.form.reset()
              // this.action = null
              // this.item = null
              // this.index = null
              this.dialog = false

          },
   
      async getMeta() {
        try {
          this.loadingMeta = true;
          const params = {service: "getMetaSelectFormDepartamentos" };
          const { data } = await this.form.get("/common", { params });
          // this.meta = data;
          console.log(data);
          if (data.nombreHospital.length > 0) {
            data.nombreHospital.forEach(element => {
              this.meta.nombreHospital.push({
                'text': element.text,
                'value': element.value
              })
            });
          }

          // if (data.tipoSubsectorOptions.length > 0) {
          //   data.tipoSubsectorOptions.forEach(element => {
          //     this.meta.tipoSubsectorOptions.push({
          //       'text': element.text,
          //       'value': element.value
          //     })
          //   });
          // }
          
          // if (data.departamentos.length > 0) {
          //   data.departamentos.forEach(element => {
          //     this.meta.departamentos.push({
          //       'text': element.text,
          //       'value': element.value
          //     })
          //   });
          // }
          // this.fndepartamento();
          // this.fnprovincia();
          
        // this.meta = data.data
          this.loadedMeta = true;
        } catch (error) {
          this.$toast("error", error.message);
        } finally {
          this.loadingMeta = false;
        }
      },
     

      async fndepartamento() {
          let departamentoId = this.form.IdDepartamento
          
          const params = {service: "getIdProvincia", departamentoId};
          const { data } = await this.form.get("/common", { params });
          console.log(data);
          this.meta.provincias = data;
      },

      async fnprovincia(){
            let provinciaId = this.form.IdProvincia
            const params = {service: "getIdDistrito", provinciaId};
            const { data } = await this.form.get("/common", { params });
            this.meta.distritos = data;
      },

      //banckend
      //$distrito = select * from distrito where idditrito = 10104
      // $distrito->idprovincia

      //$provincia = select * from provincia where idprovincia = $distrito->idprovincia
      // $provincia->iddepartamento

      //$departamento = select * from departamento where iddepartamento = $provincia->iddepartamento
      // $departamento->iddepartamento  = 1


  
    }
  };
  </script>
  
  <style>
  </style>
  