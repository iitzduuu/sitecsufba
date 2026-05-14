# IEEE Computer Society UFBA — Site Institucional

Site institucional do capítulo estudantil IEEE Computer Society da Universidade Federal da Bahia.

## Tecnologias

- PHP puro
- HTML/CSS
- JavaScript

## Como rodar localmente

### Pré-requisitos

- [XAMPP](https://www.apachefriends.org/pt_br/index.html)

### Passo a passo

1. Clone o repositório:
```bash
git clone https://github.com/iitzduuu/sitecsufba
```

2. Copie a pasta do projeto para o diretório do XAMPP:
```
C:\xampp\htdocs\sitecsufba\
```

3. Abra o XAMPP e inicie o **Apache**

4. Acesse no navegador:
```
http://localhost/sitecsufba/
```

## Estrutura do projeto

```
sitecs/
├── index.php         # Página inicial
├── eventos.php       # Página de eventos
├── projetos.php      # Página de projetos
├── estatuto.php      # Página do estatuto
├── includes/
│   ├── header.php    # Cabeçalho HTML
│   ├── nav.php       # Navegação
│   └── footer.php    # Rodapé
├── css/
│   ├── app.css       # Estilos compilados
│   └── public.css    # Estilos das páginas públicas
├── js/
│   ├── nav.js        # Script da navegação
│   └── stats-counter.js  # Contador de estatísticas
├── img/              # Imagens do site
│   └── diretoria/    # Fotos da diretoria
├── pdf/              # Arquivos PDF
└── favicon/          # Ícones do site
```

## Deploy

O site sera hospedado no WordPress do IEEE via **WP File Manager**. 
