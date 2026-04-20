<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260420145500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Update todo app schema for task importance and list title.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE todo_list CHANGE name title VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE todo CHANGE title name VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE todo ADD importance VARCHAR(20) NOT NULL DEFAULT \'medium\'');
        $this->addSql('UPDATE todo SET importance = CASE WHEN is_done = 1 THEN \'low\' ELSE \'medium\' END');
        $this->addSql('ALTER TABLE todo ALTER importance DROP DEFAULT');
        $this->addSql('ALTER TABLE todo DROP is_done, DROP created_at');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE todo ADD is_done TINYINT(1) NOT NULL DEFAULT 0, ADD created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP');
        $this->addSql('ALTER TABLE todo ALTER is_done DROP DEFAULT');
        $this->addSql('ALTER TABLE todo ALTER created_at DROP DEFAULT');
        $this->addSql('ALTER TABLE todo DROP importance');
        $this->addSql('ALTER TABLE todo CHANGE name title VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE todo_list CHANGE title name VARCHAR(255) NOT NULL');
    }
}
