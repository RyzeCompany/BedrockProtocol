<?php
declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

final class ClientboundOnlineMusicPlaybackResponsePacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_ONLINE_MUSIC_PLAYBACK_RESPONSE_PACKET;

	public int $requestId;
	public string $state;
	public string $sharedMetadata;
	public string $playbackContent;

	protected function decodePayload(ByteBufferReader $in, int $protocolId) : void{
		$this->requestId = LE::readUnsignedInt($in);
		$this->state = CommonTypes::getString($in);
		$this->sharedMetadata = CommonTypes::getString($in);
		if(strlen($this->sharedMetadata) > 32768){
			throw new PacketDecodeException("Invalid sharedMetadata");
		}
		$this->playbackContent = CommonTypes::getString($in);
		if(strlen($this->playbackContent) > 32768){
			throw new PacketDecodeException("Invalid playbackContent");
		}
	}

	protected function encodePayload(ByteBufferWriter $out, int $protocolId) : void{
		LE::writeUnsignedInt($out, $this->requestId);
		CommonTypes::putString($out, $this->state);
		if(strlen($this->sharedMetadata) > 32768){
			throw new \InvalidArgumentException("Invalid sharedMetadata");
		}
		CommonTypes::putString($out, $this->sharedMetadata);
		if(strlen($this->playbackContent) > 32768){
			throw new \InvalidArgumentException("Invalid playbackContent");
		}
		CommonTypes::putString($out, $this->playbackContent);
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleClientboundOnlineMusicPlaybackResponse($this);
	}
}
