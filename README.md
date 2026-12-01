
# Lendas Nubeiras

Aplicación móbil para o fomento de actividades interxeracionais.

**Lendas Nubeiras** é unha aplicación móbil que permite descubrir, organizar e participar en actividades dirixidas a diferentes grupos de idade, co obxectivo de fomentar o encontro, a convivencia e a interacción entre persoas de distintas xeracións.

## 🎯 Obxectivos xerais

- Desenvolver unha aplicación móbil nativa para Android que apoie a monitores durante a dinamización de actividades dirixidas a distintos grupos de idade.
- Facilitar a organización de actividades que favorezan o encontro e a interacción entre persoas de diferentes xeracións.
- Deseñar unha arquitectura cliente-servidor escalable, cunha API propia e bases de datos relacionais, que minimice os datos persoais almacenados.
- Xestionar o ciclo de vida do proxecto empregando ferramentas de control de versións e metodoloxías propias do desenvolvemento de software.

## 🎯 Obxectivos específicos

- Deseñar e implementar unha interface intuitiva e accesible en Jetpack Compose, con tema claro e escuro.
- Ofrecer ao monitor un catálogo de actividades clasificadas por categoría e destinatario, que poida consultar e buscar de forma sinxela.
- Incorporar actividades dixitais interactivas con varios niveis de dificultade, e a xestión de grupos, xogadores e puntuacións, almacenados só no dispositivo.
- Desenvolver unha API RESTful segura que xestione os datos das actividades e a autenticación sen contrasinais, as sesións, os roles e os permisos de acceso.
- Deseñar e implementar unha base de datos relacional no servidor e outra local no dispositivo, sincronizando o catálogo para que a aplicación funcione sen conexión.
- Ofrecer a aplicación en galego, castelán e inglés.
- Aplicar un control de versións rigoroso mediante Git e GitHub, organizando o desenvolvemento en commits significativos.
- Garantir a calidade da aplicación mediante probas unitarias, instrumentais, de contraste, de accesibilidade, de rendemento e manuais.

## 🛠️ Tecnoloxías

| Compoñente             | Tecnoloxía                   |
|------------------------|------------------------------|
| Aplicación móbil       | Kotlin + Jetpack Compose     |
| API / Backend          | PHP                          |
| Base de datos          | MySQL                        |
| Aloxamento (temporal)  | VPS en Google Cloud Platform |
| Sistema de construción | Gradle                       |

## 📂 Estrutura do repositorio

O código fonte está organizado nos seguintes directorios e módulos:

    lendasnubeiras/
    ├── app/                  # Módulo principal da aplicación Android
    ├── data/                 # Datos e lóxica de acceso aos datos
    ├── docs/                 # Manuais e documentación do proxecto en PDF
    ├── ui/                   # Interface de usuario con Jetpack Compose
    ├── servidorapi/          # Código fonte da API REST
    └── gradle/               # Configuración de Gradle

## 💻 Código fonte

O código fonte da aplicación Android está organizado nos módulos `app`, `data` e `ui`, utilizando Gradle como sistema de construción.

O backend está implementado mediante unha API REST propia, cuxo código fonte se atopa no directorio `servidorapi`.

O repositorio contén tanto o código da aplicación móbil como o da API.

## 📖 Documentación

Os manuais e a documentación do proxecto están dispoñibles en formato PDF no directorio [`docs/`](https://github.com/aprengal/lendasnubeiras/tree/main/docs) do repositorio.

## 🚀 Estado do proxecto

**Finalizado — Proxecto Final de Ciclo (2026).**

O desenvolvemento do proxecto está completado.

## 🔗 Repositorio

[github.com/aprengal/lendasnubeiras](https://github.com/aprengal/lendasnubeiras)

## ✍️ Autor

*Diego Villar*

## 📄 Licenza

Este proxecto está baixo a licenza MIT, aínda que hai varias fontes que contan con outra licenza.