-- Create tenant_a database
CREATE DATABASE tenant_a WITH OWNER postgres ENCODING 'UTF8';

-- Grant privileges
GRANT ALL PRIVILEGES ON DATABASE tenant_a TO postgres;
