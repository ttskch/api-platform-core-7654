<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260107063232 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('INSERT INTO article (title, content, date, published) VALUES ("title1", "content1", "2026-01-01", true)');
        $this->addSql('INSERT INTO article (title, content, date, published) VALUES ("title2", "content2", "2026-01-02", false)');
        $this->addSql('INSERT INTO article (title, content, date, published) VALUES ("title3", "content3", "2026-01-03", false)');

        $this->addSql('INSERT INTO comment (article_id, content) VALUES (1, "content1-1")');
        $this->addSql('INSERT INTO comment (article_id, content) VALUES (1, "content1-2")');
        $this->addSql('INSERT INTO comment (article_id, content) VALUES (2, "content2-1")');
        $this->addSql('INSERT INTO comment (article_id, content) VALUES (2, "content2-2")');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DELETE FROM article');
        $this->addSql('DELETE FROM comment');
        $this->addSql('SELECT setval("article_id_seq", 1, false)")');
        $this->addSql('SELECT setval("comment_id_seq", 1, false)")');
    }
}
