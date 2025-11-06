<?php

namespace App\Services;

use Exception;
use SoapClient;
use SoapFault;
use DOMDocument;
use DOMXPath;

class JossoAuthService
{
    private $wsdl_identity_provider;
    private $wsdl_identity_manager;
    
    public function __construct()
    {
        $this->wsdl_identity_provider = "http://authpre.senasofiaplus.edu.co/josso/services/SSOIdentityProvider?wsdl";
        $this->wsdl_identity_manager = "http://authpre.senasofiaplus.edu.co/josso/services/SSOIdentityManager?wsdl";
    }
    
    /**
     * Genera el ID de aserción para un usuario
     */
    public function generateAssertionId($username, $password)
    {
        try {
            $msg = '<soapenv:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ass="http://josso.org/gateway/ws/1.1/wsdl/soapbinding/IdentityProvider/assertIdentityWithSimpleAuthentication">
                <soapenv:Header/>
                <soapenv:Body>
                    <ass:assertIdentityWithSimpleAuthentication soapenv:encodingStyle="http://schemas.xmlsoap.org/soap/encoding/">
                        <AssertIdentityWithSimpleAuthenticationRequest xsi:type="prot:AssertIdentityWithSimpleAuthenticationRequestType" xmlns:prot="http://josso.org/gateway/ws/1.1/protocol">
                            <securityDomain xsi:type="xsd:string">josso</securityDomain>
                            <username xsi:type="xsd:string">' . htmlspecialchars($username) . '</username>
                            <password xsi:type="xsd:string">' . htmlspecialchars($password) . '</password>
                        </AssertIdentityWithSimpleAuthenticationRequest>
                    </ass:assertIdentityWithSimpleAuthentication>
                </soapenv:Body>
            </soapenv:Envelope>';

            $response = $this->sendSoapRequest($this->wsdl_identity_provider, $msg);
            
            $xml = simplexml_load_string($response);
            if ($xml === false) {
                throw new Exception('Error al procesar la respuesta de autenticación');
            }
            
            $assertionId = $xml->xpath('//assertionId');
            if (!empty($assertionId)) {
                return (string) $assertionId[0];
            } else {
                throw new Exception('Credenciales incorrectas o servicio JOSSO no disponible');
            }
        } catch (Exception $e) {
            throw new Exception('No se pudo conectar con el servicio de autenticación JOSSO: ' . $e->getMessage());
        }
    }
    
    /**
     * Genera la sesión a partir del assertion ID
     */
    public function generateSession($josso_assertion_id)
    {
        try {
            $msg = '<soapenv:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:res="http://josso.org/gateway/ws/1.1/wsdl/soapbinding/IdentityProvider/resolveAuthenticationAssertion">
            <soapenv:Header/>
            <soapenv:Body>
                <res:resolveAuthenticationAssertion soapenv:encodingStyle="http://schemas.xmlsoap.org/soap/encoding/">
                    <ResolveAuthenticationAssertionRequest xsi:type="prot:ResolveAuthenticationAssertionRequestType" xmlns:prot="http://josso.org/gateway/ws/1.1/protocol">
                        <assertionId xsi:type="xsd:string">' . htmlspecialchars($josso_assertion_id) . '</assertionId>   
                    </ResolveAuthenticationAssertionRequest>
                </res:resolveAuthenticationAssertion>
            </soapenv:Body>
            </soapenv:Envelope>';

            $response = $this->sendSoapRequest($this->wsdl_identity_provider, $msg);
            
            $xml = simplexml_load_string($response);
            if ($xml === false) {
                throw new Exception('Error al procesar la respuesta de sesión');
            }
            
            $sessionIdElements = $xml->xpath('//ssoSessionId');
            if (empty($sessionIdElements)) {
                throw new Exception('No se pudo generar la sesión de usuario');
            }
            
            return (string) $sessionIdElements[0];
        } catch (Exception $e) {
            throw new Exception('Error al generar la sesión de usuario: ' . $e->getMessage());
        }
    }
    
    /**
     * Busca información del usuario en la sesión
     */
    public function findUserInSession($session)
    {
        try {
            $msg = '<soapenv:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:fin="http://josso.org/gateway/ws/1.1/wsdl/soapbinding/IdentityManager/findUserInSession">
            <soapenv:Header/>
            <soapenv:Body>
               <fin:findUserInSession soapenv:encodingStyle="http://schemas.xmlsoap.org/soap/encoding/">
                  <FindUserInSessionRequest xsi:type="prot:FindUserInSessionRequestType" xmlns:prot="http://josso.org/gateway/ws/1.1/protocol">
                     <ssoSessionId xsi:type="xsd:string">' . htmlspecialchars($session) . '</ssoSessionId>
                  </FindUserInSessionRequest>
               </fin:findUserInSession>
            </soapenv:Body>
         </soapenv:Envelope>';

            $response = $this->sendSoapRequest($this->wsdl_identity_manager, $msg);

            $doc = new DOMDocument();
            $loadResult = @$doc->loadXML($response);
            if (!$loadResult) {
                throw new Exception('Error al procesar los datos del usuario');
            }

            $xpath = new DOMXPath($doc);
            $nameElement = $xpath->query('//multiRef/name[@xsi:type="xsd:string"]')->item(0);

            if ($nameElement) {
                $name = $nameElement->nodeValue;
                return explode(',', $name);
            } else {
                throw new Exception('No se pudo encontrar la información del usuario en JOSSO');
            }
        } catch (Exception $e) {
            throw new Exception('Error al obtener los datos del usuario: ' . $e->getMessage());
        }
    }
    
    /**
     * Envía solicitud SOAP
     */
    private function sendSoapRequest($wsdl, $msg, $timeout = 50)
    {
        $options = array(
            'trace' => 1,
            'exceptions' => true,
            'soap_version' => SOAP_1_1,
            'connection_timeout' => $timeout
        );
        
        try {
            $client = new SoapClient($wsdl, $options);
            return $client->__doRequest($msg, $wsdl, '', SOAP_1_1);
        } catch (SoapFault $e) {
            throw new Exception('El servicio JOSSO no está respondiendo en este momento. Por favor intente más tarde.');
        } catch (Exception $e) {
            throw new Exception('Error de conexión con el servicio de autenticación. Por favor intente más tarde.');
        }
    }
    
    /**
     * Autentica usuario y retorna información para LMS
     */
    public function authenticateUser($typeDocument, $document, $password)
    {
        // Formato de usuario para JOSSO
        $username = strtoupper($typeDocument) . "," . $document . ",";
        
        // Genera el token de aserción
        $assertionId = $this->generateAssertionId($username, $password);
        
        if (empty($assertionId)) {
            throw new Exception('Información de usuario inválida');
        }
        
        return [
            'assertion_id' => $assertionId,
            'username' => $username,
            'document' => $document,
            'type_document' => $typeDocument
        ];
    }
} 