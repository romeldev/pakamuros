<template>
  <div class="container">
    <v-card>
      <v-form>
        <v-container>
          <v-row>
            <v-col cols="12">
              <label
                ><v-icon>mdi-file-document-outline</v-icon>
                <input
                  accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                  type="file"
                  id="file"
                  ref="file"
                  style="width: 700px;"
                  v-on:change="handleFileUpload()"
                />
              </label>
            </v-col>
            <v-col cols="12">
              <v-btn color="primary" @click="submitFile()" outlined><v-icon left>mdi-cloud-upload-outline</v-icon>   Cargar</v-btn>
            </v-col>
          </v-row>
        </v-container>
      </v-form>
    </v-card>
  </div>
</template>

<script>
export default {
  /*
      Defines the data used by the component
    */
  data() {
    return {
      file: null,
    };
  },

  methods: {
    /*
        Submits the file to the server
      */
    submitFile() {
      /*
                Initialize the form data
            */
      let formData = new FormData();

      /*
                Add the form data we need to submit
            */
      formData.append("file", this.file);

      /*
          Make the request to the POST /single-file URL
        */
      axios
        .post("/api/mantenimiento/catalogo-servicio/upload", formData, {
          headers: {
            "Content-Type": "multipart/form-data",
          },
        })
        .then(({ data }) => {
          Toast.fire({
            icon: "success",
            title: data.message,
          });
        })
        .catch((error) => {
          Toast.fire({
            icon: "error",
            title: error.response.data.message,
          });
        })
        .finally(() => {});
    },
    /*
        Handles a change on the file upload
      */
    handleFileUpload() {
      this.file = this.$refs.file.files[0];
    },
  },
};
</script>
