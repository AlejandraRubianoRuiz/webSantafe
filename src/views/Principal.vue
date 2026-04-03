<template>
  <div>
    <div style="display: flex; justify-content: center; align-items: center; height: 30vh; text-align: center;">
      <p><strong>Dobladora y Cortadora Santafe</strong> fue fundada en 1998 para ofrecer servicios de corte y doblez de
        láminas metálicas. También realiza punzonado, soldadura, <br> oxicorte, corte con plasma, corte con láser y
        rolado.
        Su planta y oficinas
        están en el
        suroccidente de Bogotá, con un equipo de 10 personas y más de 20 años de experiencia.
        <br>
        <br>
        <strong> Objetivos: </strong> Crecimiento, Calidad del producto, Ampliación de servicios y Satisfacción del
        cliente.
        <br>
        <strong> Principios: </strong> Trabajo en equipo, Mejora continua, Autocuidado, Orden y aseo.
        <br>
      </p>
    </div>
    <Carousel />
    <br>
    <div>
      <b-card-group deck id="cardGroup">
        <b-card id="card01" :img-src="require('@/assets/empresa.jpg')" img-height="180px" img-width="auto"
          img-alt="Image" img-top>
          <b-card-text>
            <strong id="sub_Title">
              <p>Misión</p>
            </strong>{{ mision }}
            <hr color="#A6323B" />
            <strong id="sub_Title">
              <p>Visión</p>
            </strong>{{ vision }}
          </b-card-text>
        </b-card>

        <b-card :img-src="require('@/assets/servicios.jpg')" id="card02" img-height="180px" img-width="auto"
          img-alt="Image" img-top>
          <b-card-text>
            <strong id="sub_Title">
              <p>Servicios</p>
            </strong>
            <p>
              Corte y doblez de lámina metálica (hasta 3/8”), rolado de láminas, tubos,
              platinas y ángulos (hasta 5/8”), abombado y pestañado de tapas, oxicorte (hasta 4”), corte con plasma CNC
              (hasta 12 mm), corte con láser (hasta 12mm), punzonado (hasta 22 mm), y corte en cizalla múltiple.
              <br><br>
              <strong>Productos disponibles:</strong> Láminas metálicas HR, CR, inoxidable, galvanizada y alfajor; vigas
              IPE, HEA, HEB; canales UPN; placas HR (1/2” a 4”); discos de corte, soldaduras MIG y electrodo, ángulos,
              platinas, varillas y tubería.
            </p>
            <b-button variant="danger" class="btn"><router-link to="/Servicios">Conoce Más</router-link></b-button>
          </b-card-text>
        </b-card>

        <b-card :img-src="require('@/assets/estrategia.jpg')" id="card01" img-alt="Image" img-height="180px"
          img-width="auto" img-top>
          <b-card-text>
            <strong id="sub_Title">
              <p>Estrategia Empresarial</p>
            </strong>
            <p>
              <strong>Dobladora & Cortadora Santafe</strong> desarrolla nuevos procesos y herramientas para atraer
              clientes de distintos sectores, e implementa un sistema de gestión de calidad ISO 9001 para mejorar la
              atención al cliente y la capacitación del personal.
              <br><br>
              En cuanto a salud ocupacional, seguridad industrial y medio ambiente, la empresa asume su responsabilidad
              protegiendo a sus trabajadores, clientes y entorno, gestionando recursos para prevenir riesgos,
              accidentes, enfermedades y cumplir con la normativa vigente.
            </p>

            <br />
          </b-card-text>
        </b-card>
      </b-card-group>
    </div>
  </div>
</template>
<script>
import Carousel from "@/components/Carousel.vue";
export default {
  components: {
    Carousel,
  },
  data() {
    return {
      mision: "Dobladora y Cortadora Santafe ofrece servicios y productos de ferretería, con un compromiso de mejora continua y calidad para lograr un crecimiento sostenible que beneficie a todas las partes interesadas.",
      vision: "Ser una empresa competitiva y rentable, con procesos eficaces que generen satisfacción a clientes, empleados y accionistas, actuando con responsabilidad social y ambiental.",
      resumen1:
        "Dobladora y Cortadora SantaFe surge a mediados de 1998 con el fin de dar respuesta a la creciente demanda de servicios de corte y doblez de láminas metálicas para la industria en general. Siendo así, prestamos servicios de corte, doblez, punzonado, soldadura, oxicorte, corte con plasma y rolado sobre laminas metálicas de diferente tipo y espesor. ",
      resumen2:
        "Nuestra planta de producción está ubicada en la zona sur-occidental en la ciudad de Bogotá junto con nuestras oficinas administrativas; hoy en día contamos con una estructura organizacional de 10 personas y ",
      frase: "más de 20 años de experiencia",
      resumen3:
        "Tenemos objetivos claros y alcanzables el tiempo tales como: generar crecimiento, asegurar la conformidad del producto, ampliar la gama de servicios y cumplir los requisitos acordados con el cliente; para cumplir con estos objetivos seguimos los siguientes Principios Fundamentales: ",
    };
  },
};
</script>
<style>
#historia {
  border: solid 1.8px;
  font-size: 18px;
  margin-left: 20px;
  margin-right: 20px;
  margin-bottom: 10px;
  margin-top: 10px;
}

#historia2 {
  font-size: 14px;
}

#sub_Title {
  font-size: 17px;
}

#cardGroup {
  margin-left: 10px;
  margin-right: 10px;
  font-size: 13px;
}

#card01 {
  border: solid 1.5px #545456;
}

#card02 {
  border: solid 1.5px #a6323b;
}

#cardGroup a {
  text-decoration: none;
  color: white;
}

.btn {
  font-size: 12px;
  text-decoration: none;
}
</style>