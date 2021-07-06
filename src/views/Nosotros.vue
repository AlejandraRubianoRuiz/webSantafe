<template>
  <div>
    <b-card
      id="historia"
      header-border-variant="dark"
      header-bg-variant="dark"
      header-text-variant="light"
      border-variant="dark"
      bg-variant="default"
      text-variant="dark"
      header="~ H I S T O R I A ~"
      class="text-center"
    >
      <b-card-text id="historia2">
        <p id="phist">{{ historia1 }}</p>
        <p id="phist">{{ historia2 }}</p>
        <p id="phist">{{ historia3 }}</p>
      </b-card-text>
    </b-card>
    <div>
      <b-card-group deck class="tarjetas">
        <b-card
          class="card"
          header="ESTRATEGIA EMPRESARIAL"
          header-text-variant="white"
          header-tag="header"
          header-bg-variant="dark"
          border-variant="dark"
          title="~ Objetivos Empresariales ~"
          style="max-width: 150rem"
        >
          <b-card-text>
            <ul type="square">
              <li>{{ obj1 }}</li>
              <li>{{ obj2 }}</li>
              <li>{{ obj3 }}</li>
              <li>{{ obj4 }}</li>
              <li>{{ obj5 }}</li>
            </ul>
          </b-card-text>
        </b-card>

        <b-card
        class="card"
          header="ESTRATEGIA EMPRESARIAL"
          header-text-variant="white"
          header-tag="header"
          header-bg-variant="danger"
          border-variant="danger"
          title="~ Principios Fundamentales ~"
          style="max-width: 150rem"
        >
          <b-card-text>
            <ul type="circle">
              <li><strong>Tabrajo en Equipo: </strong>{{ pcp1 }}</li>
              <li><strong>Mejora Continua: </strong>{{ pcp2 }}</li>
              <li><strong>Autocuidado: </strong>{{ pcp3 }}</li>
              <li><strong>Orden y Aseo:</strong>{{ pcp4 }}</li>
            </ul>
          </b-card-text>
        </b-card>
      </b-card-group>
    </div>
    <div>
      <b-card-group deck class="tarjetas">
        <b-card
        class="card"
          header="ESTRATEGIA EMPRESARIAL"
          header-text-variant="white"
          header-tag="header"
          header-bg-variant="danger"
          border-variant="danger"
          title="~ Política de Calidad ~"
          style="max-width: 150rem"
        >
          <b-card-text>
            <p class="overflow-visible">{{ p_calidad }}</p>
            <strong><p>Objetivos de Calidad</p></strong>
            <ul type="circle">
              <li>{{ objC1 }}</li>
              <li>{{ objC2 }}</li>
              <li>{{ objC3 }}</li>
            </ul>
          </b-card-text>
        </b-card>
        <b-card
        class="card"
          header="ESTRATEGIA EMPRESARIAL"
          header-text-variant="white"
          header-tag="header"
          header-bg-variant="dark"
          border-variant="dark"
          title="~ Seguridad & Medio Ambiente ~"
          style="max-width: 150rem"
        >
          <b-card-text>
            <p>
              {{ p_SeguridadyMedioAm }}<strong> Objetivos Específicos.</strong>
            </p>

            <ul type="square">
              <li>{{ objES1 }}</li>
              <li>{{ objES2 }}</li>
              <li>{{ objES3 }}</li>
              <li>{{ objES4 }}</li>
              <li>{{ objES5 }}</li>
            </ul>
          </b-card-text>
        </b-card>
      </b-card-group>
    </div>
  </div>
</template>
<script>
export default {
  data() {
    return {
      historia1:
        "En el año 1988 se fundó la Industria de Cortes y Dobleces Santafe Ltda, en la ciudad de Bogotá," +
        " dando respuesta a la creciente demanda de servicios de corte y doblez de láminas metálicas para la industria " +
        "en general. Posteriormente, la empresa cambió de razón social y adoptó el nombre actual de DOBLADORA & CORTADORA" +
        " SANTAFE SAS.",
      historia2:
        " Desde su inicio la empresa se ha dedicado a prestar servicio de corte, doblez, rolado, punzonado y " +
        "oxicorte sobre láminas metálicas de diferentes tipos y espesor. Nuestra planta de producción está ubicada en la zona " +
        "sur-occidental de Bogotá al igual que las oficinas administrativas. Los procesos de producción se desarrollan en maquinas " +
        "hidráulicas con visualización digital para asegurar la calidad del servicio.",
      historia3:
        "Hoy en día contamos con una estructura organizacional de 10 personas y más de 20 años de experiencia en el sector" +
        " ferretero. En el año 2011 la empresa fue adquirida por un grupo de industriales de amplia trayectoria con los objetivos " +
        "claros de generar crecimiento, asegurar la conformidad del producto, ampliar la gama de servicios y cumplir los requisitos " +
        "acordados con el cliente.",
      obj1: "Gestionar nuevos clientes en los sectores de transporte, construccion,eléctrico, petrolero, minero e infraestructura.",
      obj2: "Mantener la rentabilidad y el crecimiento continuo.",
      obj3: "Desarrollar nuevos herramentales y procesos.",
      obj4: "Adquirir maquinaria para prestar nuevos servicios.",
      obj5: "Implementar y certificar el sistema de gestion de calidad bajo la norma ISO-9001",
      pcp1: "Comprendemos la importancia de la comunicación permanente para tomar las mejores decisiones.",
      pcp2: "Somos personas comprometidas con hacer las cosas cada vez mejor.",
      pcp3: "Realizamos operaciones productivas sin correr riesgos y protegiendo nuestra integridad física.",
      pcp4: "Mantenemos organizada y limpia la empresa para facilitar nuestra labor.",
      p_calidad:
        "Dobladora y Cortadora Santafe S.A.S, empresa dedicada a la prestacion de servicios y venta de productos de ferreteria," +
        " adquiere el compromiso de satisfacer los requisitos del cliente y mejorar continuamente la eficacia de su sistema de gestion" +
        " de la calidad.",
      objC1: "Satisfacer los requisitos del cliente.",
      objC2:
        "Certificar el sistema de gestion de calidad bajo la norma ISO-9001.",
      objC3: "Mejorar la competencia del personal.",
      p_SeguridadyMedioAm:
        "Dobladora y Cortadora Santafe S.A.S acepta su responsabilidad por la protección integral de sus funcionarios," +
        " clientes y medio ambiente.Gestionará los recursos necesarios para cumplir con los siguientes",
      objES1: "Reducir los riesgos laborales.",
      objES2: "Prevenir la aparición de enfermedades Profesionales.",
      objES3:
        "Realizar actividades de prevención en salud ocupacional, seguridad industrial y medio ambiente.",
      objES4:
        "Capacitar al personal para la respuesta oportuna ante emergencias.",
      objES5: "Minimizar los impactos generados al medio ambiente.",
    };
  },
};
</script>
<style>
#historia {
  border: solid 1.8px;
  font-family: Cambria, Cochin, Georgia, Times, "Times New Roman", serif;
  font-size: 20px;
  margin-left: 20px;
  margin-right: 20px;
  margin-bottom: 10px;
  margin-top: 10px;
}
p {
  font-size: 14px;
}
#phist{
  font-size: 15px;
}
.tarjetas {
  margin-left: 23px;
  margin-right: 23px;
  margin-top: 10px;
  margin-bottom: 10px;
}
.card{
  border: solid 1.5px;
}
</style>