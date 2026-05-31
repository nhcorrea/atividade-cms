# Atividade Prática – Desenvolvimento de e-commerce com CMS (Unidade 3)

Loja virtual desenvolvida em **WordPress + WooCommerce**: a "Loja de Pijamas".

## Arquivos do repositório

- `woocommerce_db.sql` – banco de dados completo da loja
- `arquivos-loja/wp-config.php` – arquivo de configuração do WordPress
- `arquivos-loja/uploads/` – imagens dos produtos e a logo

> O WordPress e o plugin WooCommerce não foram incluídos no repositório por
> serem arquivos padrão (e grandes). Basta baixá-los e seguir os passos abaixo
> para reconstruir a loja com os dados do `.sql`.

## Como rodar no XAMPP

1. Instalar o XAMPP e iniciar o **Apache** e o **MySQL**.
2. Baixar o WordPress em [wordpress.org/download](https://wordpress.org/download/),
   descompactar e copiar para `C:\xampp\htdocs\woocommerce`
   (a loja ficará em `localhost/woocommerce`).
3. Substituir o `wp-config.php` da pasta `woocommerce` pelo que está em `arquivos-loja/`.
4. Copiar a pasta `arquivos-loja/uploads` para `C:\xampp\htdocs\woocommerce\wp-content\`.
5. Abrir `localhost/phpmyadmin`, criar o banco **woocommerce_db** e, na aba
   **Importar**, selecionar o `woocommerce_db.sql` e executar.
6. Entrar em `localhost/woocommerce/wp-admin` (usuário **admin** / senha **admin123**)
   e instalar o plugin **WooCommerce** em *Plugins > Adicionar novo*.
7. Acessar `localhost/woocommerce` para ver a loja.

## O que a loja contém

- Categoria **Pijamas** (com slug, imagem e descrição)
- 3 produtos com descrição, preço, estoque, dimensões e imagem:
  - Pijama Laranja — R$ 20,00
  - Pijama Azul — R$ 40,00 → **R$ 35,00**
  - Pijama Rosa — R$ 30,00 → **R$ 25,00**
- Formas de pagamento (Transferência bancária e Pagamento na entrega)
- Frete fixo de R$ 5,00
- Impostos desativados
- Logo da loja
- Página inicial estilizada (banner + Novos produtos + Promoções)
