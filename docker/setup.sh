#!/bin/sh
# First-run WordPress setup for the Docker demo.
# Runs inside the wordpress:cli container after MariaDB is healthy.
set -eu

echo "Waiting for WordPress files and database..."
until wp core version --allow-root >/dev/null 2>&1; do
  sleep 2
done

if ! wp core is-installed --allow-root >/dev/null 2>&1; then
  echo "Installing WordPress..."
  wp core install \
    --url="${WP_URL}" \
    --title="UGM AI CoE" \
    --admin_user="${WP_ADMIN_USER}" \
    --admin_password="${WP_ADMIN_PASSWORD}" \
    --admin_email="${WP_ADMIN_EMAIL}" \
    --skip-email \
    --allow-root
fi

wp theme activate ugm-ai-coe --allow-root
wp option update blogname "UGM AI CoE" --allow-root

ensure_page() {
  slug="$1"
  title="$2"
  template="$3"
  page_id=$(wp post list --post_type=page --post_status=any --name="$slug" --field=ID --allow-root 2>/dev/null | head -n 1)
  if [ -z "$page_id" ]; then
    page_id=$(wp post create \
      --post_type=page \
      --post_title="$title" \
      --post_name="$slug" \
      --post_status=publish \
      --porcelain \
      --allow-root)
  fi
  wp post update "$page_id" \
    --post_title="$title" \
    --post_name="$slug" \
    --post_status=publish \
    --allow-root >/dev/null
  if [ -n "$template" ]; then
    wp post meta update "$page_id" _wp_page_template "$template" --allow-root >/dev/null
  fi
  echo "$page_id"
}

echo "Creating theme pages..."
home_id=$(ensure_page "home" "Home" "")
news_id=$(ensure_page "news" "News" "page-news.php")
academics_id=$(ensure_page "academics" "Academics" "page-academics.php")
research_id=$(ensure_page "research" "Research" "page-research.php")
programs_id=$(ensure_page "programs" "Programs" "page-programs.php")
regulation_id=$(ensure_page "regulation" "Regulation & Policy" "")
about_id=$(ensure_page "about" "About" "")
contact_id=$(ensure_page "contact" "Contact" "")
board_id=$(ensure_page "board-working-committee" "Board & Committee" "page-board-working-committee.php")
collaboration_id=$(ensure_page "collaboration" "Partners" "page-collaboration.php")

wp option update show_on_front page --allow-root
wp option update page_on_front "$home_id" --allow-root
wp option update page_for_posts 0 --allow-root

echo "Creating primary menu..."
if ! wp menu list --fields=slug --format=csv --allow-root | grep -qx "primary"; then
  wp menu create "Primary" --allow-root >/dev/null
fi

if [ "$(wp menu item list primary --format=count --allow-root 2>/dev/null || echo 0)" -eq 0 ]; then
  wp menu item add-post primary "$home_id" --title="Home" --allow-root >/dev/null
  wp menu item add-post primary "$news_id" --title="News" --allow-root >/dev/null
  wp menu item add-post primary "$academics_id" --title="Academics" --allow-root >/dev/null
  wp menu item add-post primary "$research_id" --title="Research" --allow-root >/dev/null
  wp menu item add-post primary "$programs_id" --title="Programs" --allow-root >/dev/null
  wp menu item add-post primary "$regulation_id" --title="Regulation & Policy" --allow-root >/dev/null
  wp menu item add-post primary "$about_id" --title="About" --allow-root >/dev/null
fi

wp menu location assign primary primary --allow-root
wp rewrite structure '/%postname%/' --allow-root
wp rewrite flush --hard --allow-root

# WordPress lives at the container root behind a /ugmai reverse proxy.
# RewriteBase /ugmai/ sends Apache to a path that does not exist (HTTP 500).
if [ -f /var/www/html/.htaccess ]; then
  sed -i 's#/ugmai/#/#g' /var/www/html/.htaccess
fi

echo "Setup finished. Home: ${WP_URL}"
