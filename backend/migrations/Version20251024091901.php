<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251024091901 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE process_header (id INT AUTO_INCREMENT NOT NULL, raw_data_file VARCHAR(255) NOT NULL, etl_file VARCHAR(255) NOT NULL, summary_file VARCHAR(255) NOT NULL, process_date DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', uploaded_to_sftp TINYINT(1) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `user` (id INT AUTO_INCREMENT NOT NULL, process_header_id INT NOT NULL, first_name VARCHAR(255) NOT NULL, last_name VARCHAR(255) NOT NULL, maiden_name VARCHAR(255) DEFAULT NULL, age INT NOT NULL, gender VARCHAR(10) NOT NULL, email VARCHAR(255) NOT NULL, phone VARCHAR(20) NOT NULL, username VARCHAR(255) NOT NULL, birth_date VARCHAR(255) NOT NULL, blood_group VARCHAR(10) NOT NULL, height DOUBLE PRECISION NOT NULL, weight DOUBLE PRECISION NOT NULL, eye_color VARCHAR(20) NOT NULL, hair JSON NOT NULL, address VARCHAR(255) NOT NULL, city VARCHAR(255) NOT NULL, state VARCHAR(255) NOT NULL, coordinates JSON NOT NULL, university VARCHAR(255) NOT NULL, company JSON NOT NULL, ein VARCHAR(20) NOT NULL, ssn VARCHAR(20) NOT NULL, role VARCHAR(20) NOT NULL, INDEX IDX_8D93D649B4B05D30 (process_header_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE user_summary (id INT AUTO_INCREMENT NOT NULL, process_header_id INT NOT NULL, total_users INT NOT NULL, total_male INT NOT NULL, total_female INT NOT NULL, average_age DOUBLE PRECISION NOT NULL, average_height DOUBLE PRECISION NOT NULL, average_weight DOUBLE PRECISION NOT NULL, blood_group_distribution JSON NOT NULL, university_distribution JSON NOT NULL, INDEX IDX_96257869B4B05D30 (process_header_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE `user` ADD CONSTRAINT FK_8D93D649B4B05D30 FOREIGN KEY (process_header_id) REFERENCES process_header (id)');
        $this->addSql('ALTER TABLE user_summary ADD CONSTRAINT FK_96257869B4B05D30 FOREIGN KEY (process_header_id) REFERENCES process_header (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE `user` DROP FOREIGN KEY FK_8D93D649B4B05D30');
        $this->addSql('ALTER TABLE user_summary DROP FOREIGN KEY FK_96257869B4B05D30');
        $this->addSql('DROP TABLE process_header');
        $this->addSql('DROP TABLE `user`');
        $this->addSql('DROP TABLE user_summary');
    }
}
