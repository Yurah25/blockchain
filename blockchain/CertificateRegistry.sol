// SPDX-License-Identifier: MIT
pragma solidity ^0.8.20;

/// @title CertificateRegistry
/// @notice Stores document and certificate-code hashes to make tampering detectable.
/// @dev Demo contract: owner is the only account allowed to register/revoke.
contract CertificateRegistry {
    address public owner;

    struct Certificate {
        bytes32 documentHash;
        bool exists;
        bool revoked;
        address issuer;
        uint64 issuedAt;
    }

    mapping(bytes32 => Certificate) private certificatesByCodeHash;

    event CertificateRegistered(bytes32 indexed codeHash, bytes32 indexed documentHash, address indexed issuer, uint64 issuedAt);
    event CertificateRevoked(bytes32 indexed codeHash, address indexed revokedBy, uint64 revokedAt);

    modifier onlyOwner() {
        require(msg.sender == owner, "Only contract owner");
        _;
    }

    constructor() {
        owner = msg.sender;
    }

    function registerCertificate(bytes32 codeHash, bytes32 documentHash) external onlyOwner {
        require(codeHash != bytes32(0), "Empty code hash");
        require(documentHash != bytes32(0), "Empty document hash");
        require(!certificatesByCodeHash[codeHash].exists, "Certificate code already registered");

        certificatesByCodeHash[codeHash] = Certificate({
            documentHash: documentHash,
            exists: true,
            revoked: false,
            issuer: msg.sender,
            issuedAt: uint64(block.timestamp)
        });

        emit CertificateRegistered(codeHash, documentHash, msg.sender, uint64(block.timestamp));
    }

    function revokeCertificate(bytes32 codeHash) external onlyOwner {
        Certificate storage cert = certificatesByCodeHash[codeHash];
        require(cert.exists, "Certificate not found");
        require(!cert.revoked, "Certificate already revoked");
        cert.revoked = true;
        emit CertificateRevoked(codeHash, msg.sender, uint64(block.timestamp));
    }

    function getCertificateByCodeHash(bytes32 codeHash)
        external view
        returns (bytes32 documentHash, bool exists, bool revoked, address issuer, uint64 issuedAt)
    {
        Certificate memory cert = certificatesByCodeHash[codeHash];
        return (cert.documentHash, cert.exists, cert.revoked, cert.issuer, cert.issuedAt);
    }
}
