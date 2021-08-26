<template>
  <div>
    <b-card
      id="historia"
      header-border-variant="danger"
      header-bg-variant="danger"
      header-text-variant="light"
      border-variant="danger"
      text-variant="dark"
      header=" ¿ Q U I E N E S __ S O M O S ? "
      class="text-center"
    >
      <b-card-text id="historia2">
        <p>{{ resumen1 }}</p>
        <p>{{ resumen2 }} <strong><i>{{frase}}</i></strong> en el sector ferretero.</p>
        <p>{{ resumen3 }}</p>
        <ul type="square">
          <li>
            <strong>Tabrajo en Equipo: </strong><i>{{ pcp1 }}</i>
          </li>
          <li>
            <strong>Mejora Continua: </strong><i>{{ pcp2 }}</i>
          </li>
          <li>
            <strong>Autocuidado: </strong><i>{{ pcp3 }}</i>
          </li>
          <li>
            <strong>Orden y Aseo: </strong><i>{{ pcp4 }}</i>
          </li>
        </ul>
      </b-card-text>
    </b-card>
    <Carousel />
    <div>
      <b-card-group deck id="cardGroup">
        <b-card
          id="card01"
          :img-src="require('@/assets/empresa.jpg')"
          img-height="180px"
          img-width="auto"
          img-alt="Image"
          img-top
        >
          <b-card-text>
            <strong id="sub_Title"><p>Misión</p></strong>{{ mision }}
            <hr color="#A6323B" />
            <strong id="sub_Title"><p>Visión</p></strong>{{ vision }}
          </b-card-text>
        </b-card>

        <b-card
          :img-src="require('@/assets/servicios.jpg')"
          id="card02"
          img-height="180px"
          img-width="auto"
          img-alt="Image"
          img-top
        >
          <b-card-text>
            <strong id="sub_Title"><p>Servicios</p></strong>{{ servicios }}
            <br />{{ servicios2 }}<br />
            <hr color="#A6323B" />
            <b-button variant="danger" class="btn"
              ><router-link to="/Servicios">Conoce Más</router-link></b-button
            >
          </b-card-text>
        </b-card>

        <b-card
          :img-src="require('@/assets/estrategia.jpg')"
          id="card01"
          img-alt="Image"
          img-height="180px"
          img-width="auto"
          img-top
        >
          <b-card-text>
            <strong id="sub_Title"><p>Estrategia Empresarial</p></strong>
           <p>{{estrategia1}}</p>
           <p>{{estrategia2}}</p>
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
      mision:
        "Dobladora y Cortadora Santafe S.A.S, es una empresa dedicada a la prestación de servicios y" +
        " venta de productos de ferreteria, tiene el objetivo de mejorar continuamente sus procesos y" +
        " mantener la calidad de sus productos y servicios, para lograr un crecimiento sostenible en el " +
        "tiempo que beneficie a todas sus partes interesadas.",
      vision:
        " Ser una empresa competitiva y rentable con procesos eficaces que generen satisfaccion" +
        "a sus clientes, funcionarios y accionistas con responsabilidad social y sin afectar el medio ambiente.",
      servicios:
        "Ofrecemos servicio de corte y doblez sobre lámina metálica hasta 3/8” de espesor." +
        "Rolado (curvado) de lámina metálica hasta 5/8”¨de espesor, así como también sobre tubos," +
        "platinas y ángulos. Abombado y pestañado de tapas para tanques, oxicorte hasta 4” de espesor y " +
        "corte con plasma en mesa CNC hasta 12mm de espesor. Punzonado hasta 22mm de espesor, corte de ángulo, " +
        "platina, varilla y placas en cizalla múltiple.",
      servicios2:
        "Tenemos para entrega inmediata láminas metálicas en HR, CR, inoxidable, galvanizado y " +
        "alfajor; vigas IPE, HEA, HEB; canales UPN, placas en HR de 1/2” hasta 4” de espesor; discos de " +
        "corte, soldaduras MIG y electrodo, ángulos, platinas, varillas y tubería en general.",

      pcp1: "Comprendemos la importancia de la comunicación permanente para tomar las mejores decisiones.",
      pcp2: "Somos personas comprometidas con hacer las cosas cada vez mejor.",
      pcp3: "Realizamos operaciones productivas sin correr riesgos y protegiendo nuestra integridad física.",
      pcp4: "Mantenemos organizada y limpia la empresa para facilitar nuestra labor.",
      resumen1:
        "Dobladora y Cortadora SantaFe surge a mediados de 1998 con el fin de dar respuesta a la creciente demanda de servicios de corte y doblez de láminas metálicas para la industria en general. Siendo así, prestamos servicios de corte, doblez, punzonado, soldadura, oxicorte, corte con plasma y rolado sobre laminas metálicas de diferente tipo y espesor. ",
      resumen2:
        "Nuestra planta de producción está ubicada en la zona sur-occidental en la ciudad de Bogotá junto con nuestras oficinas administrativas; hoy en día contamos con una estructura organizacional de 10 personas y ",
      frase:"más de 20 años de experiencia",
      resumen3:
        "Tenemos objetivos claros y alcanzables el tiempo tales como: generar crecimiento, asegurar la conformidad del producto, ampliar la gama de servicios y cumplir los requisitos acordados con el cliente; para cumplir con estos objetivos seguimos los siguientes Principios Fundamentales: ",
      estrategia1:"Dobladora & Cortadora SantaFe desarrolla nuevos herramentales y procesos con el fin de gestionar nuevos clientes en diferentes sectores, además, implementa un sistema de gestión de calidad bajo la norma ISO-9001 con el objetivo de satisfacer los requisitos del cliente y mejorar la competencia del personal. ",
      estrategia2:"En relación a la política de salud ocupacional, seguridad insutrial y medio ambiente, la compañia acepta su responsabilidad  por la protección integral de sus funcionarios, clientes y medio ambiente.Siendo asi, gestionará sus recursos para controlar los factores de riesgo ocupacional, prevenir accidentes de trabaos, evitar"+
      " enfermedades ocupacionales, proteger al medio ambiente y cumplir con la normatividad legal vigente.",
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
#historia2{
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