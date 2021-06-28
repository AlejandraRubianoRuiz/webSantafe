<template>
    <div class="formulario">
      <hr />
      <h5>
        <strong> <p>C O N T A C T E N O S</p></strong>
      </h5>
      <hr />
      <p>{{intro}}
      </p>
      <b-form  @submit="sendEmail" v-if="show">
        <b-form-group
          id="input-group-1"
          label="Nombre de la Empresa:"
          label-for="input-1"
        >
          <b-form-input
            id="input-1"
            v-model="form.empresa"
            type="text"
            name="company"
            placeholder="Ingrese el nombre de la empresa interesada en nuestros servicios"
            required
          ></b-form-input>
        </b-form-group>

        <b-form-group
          id="input-group-2"
          label="Nombre(s) y Apellido(s):"
          label-for="input-2"
        >
          <b-form-input
            id="input-2"
            v-model="form.name"
            type="text"
            name="name"
            placeholder="Ingrese su nombre completo"
            required
          ></b-form-input>
        </b-form-group>

        <b-form-group
          id="input-group-3"
          label="Dirección de correo electrónico:"
          label-for="input-3"
        >
          <b-form-input
            id="input-3"
            v-model="form.email"
            type="email"
            name="email"
            placeholder="Ingese su dirección de correo electrónico"
            required
          ></b-form-input>
        </b-form-group>

        <b-form-group
          id="input-group-4"
          label="Teléfono de contacto:"
          label-for="input-4"
        >
          <b-form-input
            id="input-4"
            type="text"
            name="number"
            v-model="form.telefono"
            placeholder="Ingrese un numero de contacto (celular)"
            required
          ></b-form-input>
        </b-form-group>
        <b-form-group
          id="input-group-4"
          label="Consulta, sugerencia o solicitud:"
          label-for="input-4"
        >
          <b-form-input
            id="input-4"
            type="textarea"
            name="message"
            v-model="form.msj"
            placeholder="Por favor, ecriba su mensaje a continuación..."
            required
          ></b-form-input>
        </b-form-group>
        <h6>
          ~ Nosotros no compartiremos tu información personal con nadie mas. ~
        </h6>
        <table>
          <tr>
            <td>
              <b-button type="reset" variant="secondary">Reestablecer</b-button>
              <b-button type="submit" variant="danger">Enviar</b-button>
            </td>
          </tr>
        </table>
      </b-form>
    </div>
</template>
<script>
import emailjs from 'emailjs-com';
export default {
  data() {
    return {
      intro:"Queremos mantenernos en contacto con nuestros clientes, si está"+
      " interesado en recibir más información acerca de nuestros servicios y/o productos, escríbanos.",
      form: {
        name: "",
        empresa: "",
        email: "",
        msj: "",
      },
      show: true,
    };
  },
  methods: {
     sendEmail(e) {
      e.preventDefault();
      try {
        emailjs.sendForm('service_yr8g0cy', 'template_lk04mcg', e.target,
        'user_ug2PyjtpSYw0oPXwjRhkv', {
          company:this.company,
          name: this.name,
          email: this.email,
          message: this.message
        })

      } catch(error) {
          console.log({error})
      }
      // Reset form field
      this.company=''
      this.name = ''
      this.email = ''
      this.number=''
      this.message = ''
    },
  },
};
</script>
<style>
.form-group {
  text-align: left;
}
.formulario {
  font-family: Cambria, Cochin, Georgia, Times, "Times New Roman", serif;
  font-size: 15px;
  margin-right: 50px;
  margin-left: 50px;
}
</style>